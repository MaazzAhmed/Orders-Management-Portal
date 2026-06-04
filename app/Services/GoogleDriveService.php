<?php

namespace App\Services;

use Google\Client as GoogleClient;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class GoogleDriveService
{
    protected Drive $drive;

    public function __construct()
    {
        $client = new GoogleClient();

        $credentialsPath = storage_path('app/google/credentials.json');
        $tokenPath = storage_path('app/google/google_token.json');

        if (!file_exists($credentialsPath)) {
            throw new \Exception('Missing Google OAuth credentials.json at: ' . $credentialsPath);
        }

        if (!file_exists($tokenPath)) {
            throw new \Exception('Missing Google OAuth google_token.json at: ' . $tokenPath);
        }

        $client->setAuthConfig($credentialsPath);
        $client->addScope(Drive::DRIVE);
        $client->setAccessType('offline');
        $client->setApplicationName(config('app.name', 'MME Cloud'));

        $accessToken = json_decode(file_get_contents($tokenPath), true);

        if (!$accessToken) {
            throw new \Exception('Invalid Google OAuth token file.');
        }

        $client->setAccessToken($accessToken);

        if ($client->isAccessTokenExpired()) {
            if (!$client->getRefreshToken()) {
                throw new \Exception('Google refresh token missing. Please regenerate google_token.json using php artisan google-drive:token');
            }

            $newToken = $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());

            if (isset($newToken['error'])) {
                throw new \Exception('Failed to refresh Google token: ' . json_encode($newToken));
            }

            $accessToken = array_merge($accessToken, $newToken);

            file_put_contents($tokenPath, json_encode($accessToken, JSON_PRETTY_PRINT));

            $client->setAccessToken($accessToken);
        }

        $this->drive = new Drive($client);
    }

    public function getRootFolderId(): string
    {
        $rootFolderId = config('services.google_drive.root_folder_id');

        if (empty($rootFolderId)) {
            throw new \Exception('GOOGLE_DRIVE_ROOT_FOLDER_ID is missing in .env file.');
        }

        return $rootFolderId;
    }

    protected function escapeDriveQueryValue(string $value): string
    {
        return str_replace(["\\", "'"], ["\\\\", "\\'"], $value);
    }

    public function getOrCreateFolder(string $folderName, ?string $parentId = null): string
    {
        $parentId = $parentId ?: $this->getRootFolderId();

        $cacheKey = 'gdrive_folder_' . md5($folderName . '_' . $parentId);

        return Cache::remember($cacheKey, now()->addDays(7), function () use ($folderName, $parentId) {
            $safeFolderName = $this->escapeDriveQueryValue($folderName);

            $query = "name = '{$safeFolderName}' and mimeType = 'application/vnd.google-apps.folder' and trashed = false and '{$parentId}' in parents";

            Log::info('Searching Google Drive folder', [
                'folderName' => $folderName,
                'parentId' => $parentId,
                'query' => $query,
            ]);

            $results = $this->drive->files->listFiles([
                'q' => $query,
                'fields' => 'files(id, name)',
                'spaces' => 'drive',
            ]);

            if (count($results->getFiles()) > 0) {
                return $results->getFiles()[0]->getId();
            }

            Log::info('Creating Google Drive folder', [
                'folderName' => $folderName,
                'parentId' => $parentId,
            ]);

            $fileMetadata = new DriveFile([
                'name' => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder',
                'parents' => [$parentId],
            ]);

            $folder = $this->drive->files->create($fileMetadata, [
                'fields' => 'id, name, webViewLink',
            ]);

            return $folder->getId();
        });
    }

    public function getOrCreateOrderFolder(string $orderId): string
    {
        $rootFolderId = $this->getRootFolderId();

        $year = now()->format('Y');
        $month = now()->format('F');

        Log::info('Creating order folder path', [
            'rootFolderId' => $rootFolderId,
            'year' => $year,
            'month' => $month,
            'orderId' => $orderId,
        ]);

        $yearFolderId = $this->getOrCreateFolder($year, $rootFolderId);
        $monthFolderId = $this->getOrCreateFolder($month, $yearFolderId);
        $orderFolderId = $this->getOrCreateFolder($orderId, $monthFolderId);

        return $orderFolderId;
    }

    public function uploadFile(
        string $filePath,
        string $fileName,
        string $mimeType,
        string $folderId
    ): array {
        if (empty($folderId)) {
            throw new \Exception('Google Drive folder ID is empty while uploading file.');
        }

        Log::info('Uploading file to Google Drive', [
            'fileName' => $fileName,
            'mimeType' => $mimeType,
            'folderId' => $folderId,
        ]);

        $fileMetadata = new DriveFile([
            'name' => $fileName,
            'parents' => [$folderId],
        ]);

        $content = file_get_contents($filePath);

        $file = $this->drive->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => $mimeType,
            'uploadType' => 'multipart',
            'fields' => 'id, name, webViewLink, webContentLink',
        ]);

        $this->makeFilePublic($file->getId());

        return [
            'file_id' => $file->getId(),
            'file_url' => $file->getWebViewLink(),
            'download_url' => $file->getWebContentLink(),
        ];
    }

    public function makeFilePublic(string $fileId): void
    {
        try {
            $permission = new \Google\Service\Drive\Permission([
                'type' => 'anyone',
                'role' => 'reader',
            ]);

            $this->drive->permissions->create($fileId, $permission);
        } catch (\Exception $e) {
            Log::warning('Could not make Drive file public: ' . $fileId . ' - ' . $e->getMessage());
        }
    }

    public function deleteFile(string $fileId): void
    {
        try {
            $this->drive->files->delete($fileId);
        } catch (\Exception $e) {
            Log::warning('Could not delete Drive file: ' . $fileId . ' - ' . $e->getMessage());
        }
    }
}