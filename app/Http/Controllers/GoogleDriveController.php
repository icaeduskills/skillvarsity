<?php

namespace App\Http\Controllers;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class GoogleDriveController extends Controller
{
    //
    function auth()
    {
        $client = new Client();
        $client->setClientId(get_theme_setting('google_client_id'));
        $client->setClientSecret(get_theme_setting('google_client_secret'));
        $client->setRedirectUri("https://www.skillvarsity.in/google/callback");
        $client->addScope(Drive::DRIVE_FILE);
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');

        return redirect($client->createAuthUrl());
    }

    function callback(Request $request)
    {
        $client = new Client();
        $client->setClientId(get_theme_setting('google_client_id'));
        $client->setClientSecret(get_theme_setting('google_client_secret'));
        $client->setRedirectUri("https://www.skillvarsity.in/google/callback");

        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        session()->put('google_access_token', $token);
        Storage::disk('local')->put('google_token.json', json_encode($token));

        return "Token saved. You can now upload files.";
    }

    public static function getAuthenticatedClient()
    {
        $client = new Client();
        $client->setClientId(get_theme_setting('google_client_id'));
        $client->setClientSecret(get_theme_setting('google_client_secret'));
        $client->setRedirectUri("https://www.skillvarsity.in/google/callback");

        $token = null;
        if (session()->has('google_access_token')) {
            $token = session()->get('google_access_token');
        } elseif (Storage::disk('local')->exists('google_token.json')) {
            $token = json_decode(Storage::disk('local')->get('google_token.json'), true);
        }

        if (!$token) {
            return null;
        }

        $client->setAccessToken($token);

        if ($client->isAccessTokenExpired()) {
            if ($client->getRefreshToken()) {
                $newToken = $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
                if (!isset($newToken['error'])) {
                    session()->put('google_access_token', $newToken);
                    Storage::disk('local')->put('google_token.json', json_encode($newToken));
                    $client->setAccessToken($newToken);
                } else {
                    return null;
                }
            } else {
                return null;
            }
        }

        return $client;
    }

    function upload()
    {
        $client = self::getAuthenticatedClient();
        if (!$client) {
            return redirect()->route('google-auth');
        }

        $service = new Drive($client);

        // 1. Find or create the "backup" folder in Google Drive
        $folderName = 'icaonline-backup';
        $folderId = null;

        try {
            $query = "mimeType = 'application/vnd.google-apps.folder' and name = '{$folderName}' and trashed = false";
            $results = $service->files->listFiles([
                'q' => $query,
                'spaces' => 'drive',
                'fields' => 'files(id, name)',
                'pageSize' => 1,
            ]);

            if (count($results->getFiles()) > 0) {
                $folderId = $results->getFiles()[0]->getId();
            } else {
                $folderMetadata = new DriveFile([
                    'name' => $folderName,
                    'mimeType' => 'application/vnd.google-apps.folder'
                ]);
                $folder = $service->files->create($folderMetadata, [
                    'fields' => 'id'
                ]);
                $folderId = $folder->id;
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to find/create folder on Google Drive: ' . $e->getMessage()
            ], 500);
        }


        // 2. Locate backup files on local storage
        $backupDiskName = config('backup.backup.destination.disks')[0] ?? 'local';
        $backupName = config('backup.backup.name') ?? 'Laravel';

        $disk = Storage::disk($backupDiskName);

        $filesToUpload = [];
        if ($disk->exists($backupName)) {
            $filesToUpload = $disk->allFiles($backupName);
        } else {
            // Fallback: search for any .zip files on the disk
            $allFiles = $disk->allFiles();
            foreach ($allFiles as $file) {
                if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'zip') {
                    $filesToUpload[] = $file;
                }
            }
        }

        // Filter only ZIP files
        $zipFiles = array_filter($filesToUpload, function ($file) {
            return strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'zip';
        });

        if (empty($zipFiles)) {
            return response()->json([
                'success' => true,
                'message' => 'No backup zip files found to upload.',
                'summary' => [
                    'total_found' => 0,
                    'uploaded' => 0,
                    'skipped' => 0,
                ],
                'details' => []
            ]);
        }

        $uploadedCount = 0;
        $skippedCount = 0;
        $resultsLog = [];

        foreach ($zipFiles as $fileRelativePath) {
            $fileName = basename($fileRelativePath);
            $filePath = $disk->path($fileRelativePath);

            if (!file_exists($filePath)) {
                continue;
            }

            $fileSize = filesize($filePath);

            try {
                // Check if file already exists in the "backup" folder in Google Drive
                $checkQuery = "name = '" . str_replace("'", "\\'", $fileName) . "' and '{$folderId}' in parents and trashed = false";
                $checkResults = $service->files->listFiles([
                    'q' => $checkQuery,
                    'spaces' => 'drive',
                    'fields' => 'files(id)',
                    'pageSize' => 1,
                ]);

                if (count($checkResults->getFiles()) > 0) {
                    $skippedCount++;
                    $resultsLog[] = [
                        'file' => $fileName,
                        'status' => 'skipped',
                        'reason' => 'Already exists on Google Drive'
                    ];
                    continue;
                }

                $mimeType = 'application/zip';

                $driveFile = new DriveFile();
                $driveFile->setName($fileName);
                $driveFile->setParents([$folderId]);

                // Chunked upload for files larger than 5MB
                if ($fileSize > 5 * 1024 * 1024) {
                    $client->setDefer(true);
                    $request = $service->files->create($driveFile);

                    // 1MB chunks
                    $chunkSizeBytes = 1 * 1024 * 1024;
                    $media = new \Google\Http\MediaFileUpload(
                        $client,
                        $request,
                        $mimeType,
                        null,
                        true,
                        $chunkSizeBytes
                    );
                    $media->setFileSize($fileSize);

                    $status = false;
                    $handle = fopen($filePath, "rb");
                    while (!$status && !feof($handle)) {
                        $chunk = fread($handle, $chunkSizeBytes);
                        $status = $media->nextChunk($chunk);
                    }
                    fclose($handle);
                    $client->setDefer(false);

                    $uploadedCount++;
                    $resultsLog[] = [
                        'file' => $fileName,
                        'status' => 'uploaded',
                        'size' => round($fileSize / (1024 * 1024), 2) . ' MB'
                    ];
                } else {
                    // Simple media upload
                    $service->files->create($driveFile, [
                        'data' => file_get_contents($filePath),
                        'mimeType' => $mimeType,
                        'uploadType' => 'media',
                    ]);
                    $uploadedCount++;
                    $resultsLog[] = [
                        'file' => $fileName,
                        'status' => 'uploaded',
                        'size' => round($fileSize / 1024, 2) . ' KB'
                    ];
                }
            } catch (\Exception $e) {
                // Ensure defer is reset to false in case of an error in chunked upload
                $client->setDefer(false);
                $resultsLog[] = [
                    'file' => $fileName,
                    'status' => 'failed',
                    'error' => $e->getMessage()
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Backup upload process completed.",
            'summary' => [
                'total_found' => count($zipFiles),
                'uploaded' => $uploadedCount,
                'skipped' => $skippedCount,
                'failed' => count($zipFiles) - $uploadedCount - $skippedCount,
            ],
            'details' => $resultsLog
        ]);
    }
}
