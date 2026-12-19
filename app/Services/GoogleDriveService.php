<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;

class GoogleDriveService
{
    protected Drive $drive;
    protected string $folderId;

    public function __construct()
    {
        $client = new Client();
        
        $credentialsPath = env('GOOGLE_APPLICATION_CREDENTIALS', storage_path('app/google-service-account.json'));
        
        if (!file_exists($credentialsPath)) {
            $credentialsPath = storage_path('app/google-service-account.json');
        }
        
        $client->setAuthConfig($credentialsPath);
        $client->addScope(Drive::DRIVE_FILE);
        
        $this->drive = new Drive($client);
        $this->folderId = env('GOOGLE_DRIVE_FOLDER_ID');
    }

    public function uploadFile(string $filePath, string $fileName): string
    {
        $fileMetadata = new DriveFile([
            'name' => $fileName,
            'parents' => [$this->folderId],
        ]);

        $content = file_get_contents($filePath);

        $file = $this->drive->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => mime_content_type($filePath),
            'uploadType' => 'multipart',
            'fields' => 'id',
        ]);

        return $file->id;
    }
}