<?php

namespace App\Console\Commands;

use Google\Client as GoogleClient;
use Google\Service\Drive;
use Illuminate\Console\Command;

class GenerateGoogleDriveToken extends Command
{
    protected $signature = 'google-drive:token';

    protected $description = 'Generate Google Drive OAuth token for uploading files to My Drive';

    public function handle(): int
    {
        $credentialsPath = storage_path('app/google/credentials.json');
        $tokenPath = storage_path('app/google/google_token.json');

        if (!file_exists($credentialsPath)) {
            $this->error('Missing credentials.json file at: ' . $credentialsPath);
            return self::FAILURE;
        }

        $client = new GoogleClient();
        $client->setAuthConfig($credentialsPath);
        $client->addScope(Drive::DRIVE);
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->setApplicationName(config('app.name', 'MME Cloud'));
$client->setRedirectUri('urn:ietf:wg:oauth:2.0:oob');
        $authUrl = $client->createAuthUrl();

        $this->newLine();
        $this->info('Open this URL in your browser:');
        $this->line($authUrl);
        $this->newLine();

        $authCode = $this->ask('Paste the authorization code here');

        if (!$authCode) {
            $this->error('Authorization code is required.');
            return self::FAILURE;
        }

        $accessToken = $client->fetchAccessTokenWithAuthCode(trim($authCode));

        if (isset($accessToken['error'])) {
            $this->error('Google returned error: ' . json_encode($accessToken));
            return self::FAILURE;
        }

        if (!is_dir(dirname($tokenPath))) {
            mkdir(dirname($tokenPath), 0755, true);
        }

        file_put_contents($tokenPath, json_encode($accessToken, JSON_PRETTY_PRINT));

        $this->info('Google OAuth token saved successfully at:');
        $this->line($tokenPath);

        return self::SUCCESS;
    }
}