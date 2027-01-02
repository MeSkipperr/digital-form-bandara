<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;

class GoogleDriveService
{
    public function uploadPdf(string $namaFile, string $kontenPdf): string
    {
        $client = new Client;
        $client->setClientId(config('services.google_drive.client_id'));
        $client->setClientSecret(config('services.google_drive.client_secret'));
        $client->refreshToken(config('services.google_drive.refresh_token'));

        $driveService = new Drive($client);

        $fileMetadata = new DriveFile([
            'name' => $namaFile,
            'parents' => [config('services.google_drive.folder_id')],
        ]);

        $uploadedFile = $driveService->files->create($fileMetadata, [
            'data' => $kontenPdf,
            'mimeType' => 'application/pdf',
            'uploadType' => 'multipart',
            'fields' => 'id, webViewLink',
        ]);

        return $uploadedFile->webViewLink ?? ('https://drive.google.com/file/d/'.$uploadedFile->id.'/view');
    }
}
