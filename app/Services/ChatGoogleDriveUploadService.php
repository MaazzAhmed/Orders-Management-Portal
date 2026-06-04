<?php

namespace App\Services;

use App\Models\Order;
use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Google\Service\Drive\Permission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ChatGoogleDriveUploadService
{
    public function upload(Order $order, UploadedFile $file): array
    {
        $safeOriginalName = preg_replace('/[^A-Za-z0-9\.\-\_ ]/', '', $file->getClientOriginalName());
        $safeOriginalName = trim($safeOriginalName) ?: 'chat-file';

        $storedName = now()->format('YmdHis') . '_' . Str::random(8) . '_' . $safeOriginalName;

        $drive = $this->drive();

        $rootFolderId = env('GOOGLE_DRIVE_ROOT_FOLDER_ID');

        $chatsFolderId = $this->findOrCreateFolder($drive, 'Chats', $rootFolderId);
        $yearFolderId  = $this->findOrCreateFolder($drive, now()->format('Y'), $chatsFolderId);
        $monthFolderId = $this->findOrCreateFolder($drive, now()->format('F'), $yearFolderId);
        $orderFolderId = $this->findOrCreateFolder($drive, (string) $order->id, $monthFolderId);

        $driveFile = new DriveFile([
            'name' => $storedName,
            'parents' => [$orderFolderId],
        ]);

        $uploaded = $drive->files->create($driveFile, [
            'data' => file_get_contents($file->getRealPath()),
            'mimeType' => $file->getClientMimeType(),
            'uploadType' => 'multipart',
            'fields' => 'id,name,webViewLink,webContentLink',
        ]);

        try {
            $permission = new Permission([
                'type' => 'anyone',
                'role' => 'reader',
            ]);

            $drive->permissions->create($uploaded->id, $permission);
        } catch (\Throwable $e) {
            // Permission already exists ya Drive policy block ho to upload fail na ho
        }

        return [
            'file_name'      => $storedName,
            'file_name_user' => $safeOriginalName,
            'mime_type'      => $file->getClientMimeType(),
            'file_size'      => $file->getSize(),
            'file_url'       => $uploaded->webViewLink ?: ('https://drive.google.com/file/d/' . $uploaded->id . '/view'),
            'file_path'      => 'Chats/' . now()->format('Y') . '/' . now()->format('F') . '/' . $order->id . '/' . $storedName,
            'drive_file_id'  => $uploaded->id,
        ];
    }

    private function drive(): Drive
{
    $client = new Client();

    $client->setAuthConfig(storage_path('app/google/credentials.json'));
    $client->addScope(Drive::DRIVE);
    $client->setAccessType('offline');

    $tokenPath = storage_path('app/google/google_token.json');

    if (!file_exists($tokenPath)) {
        throw new \Exception('Google Drive token file not found: ' . $tokenPath);
    }

    $accessToken = json_decode(file_get_contents($tokenPath), true);

    if (!$accessToken || !is_array($accessToken)) {
        throw new \Exception('Invalid Google Drive token file.');
    }

    $client->setAccessToken($accessToken);

    if ($client->isAccessTokenExpired()) {
        if ($client->getRefreshToken()) {
            $newToken = $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());

            if (isset($newToken['error'])) {
                throw new \Exception('Google token refresh failed: ' . json_encode($newToken));
            }

            $mergedToken = array_merge($accessToken, $newToken);

            if (!isset($mergedToken['refresh_token']) && isset($accessToken['refresh_token'])) {
                $mergedToken['refresh_token'] = $accessToken['refresh_token'];
            }

            file_put_contents($tokenPath, json_encode($mergedToken, JSON_PRETTY_PRINT));

            $client->setAccessToken($mergedToken);
        } else {
            throw new \Exception('Google refresh token missing. Please reconnect Google Drive.');
        }
    }

    return new Drive($client);
}

    private function findOrCreateFolder(Drive $drive, string $folderName, ?string $parentId = null): string
    {
        $escapedName = str_replace("'", "\\'", $folderName);

        $query = "mimeType='application/vnd.google-apps.folder' and name='{$escapedName}' and trashed=false";

        if ($parentId) {
            $query .= " and '{$parentId}' in parents";
        }

        $folders = $drive->files->listFiles([
            'q' => $query,
            'fields' => 'files(id,name)',
            'pageSize' => 1,
        ]);

        if (count($folders->files)) {
            return $folders->files[0]->id;
        }

        $folderMetadata = new DriveFile([
            'name' => $folderName,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents' => $parentId ? [$parentId] : [],
        ]);

        $folder = $drive->files->create($folderMetadata, [
            'fields' => 'id',
        ]);

        return $folder->id;
    }
}
