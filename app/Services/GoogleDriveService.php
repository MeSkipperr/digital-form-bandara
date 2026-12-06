<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;

class GoogleDriveService
{
    public function uploadPdf(string $namaFile, string $kontenPdf): string
    {
        $client = new Client();
        $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
        $client->refreshToken(env('GOOGLE_DRIVE_REFRESH_TOKEN'));

        $driveService = new Drive($client);

        $fileMetadata = new DriveFile([
            'name' => $namaFile,
            'parents' => [env('GOOGLE_DRIVE_FOLDER_ID')],
        ]);

        $uploadedFile = $driveService->files->create($fileMetadata, [
            'data' => $kontenPdf,
            'mimeType' => 'application/pdf',
            'uploadType' => 'multipart',
            'fields' => 'id, webViewLink',
        ]);

        return $uploadedFile->webViewLink ?? ('https://drive.google.com/file/d/' . $uploadedFile->id . '/view');
    }
}