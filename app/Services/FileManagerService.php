<?php

// ─── COPY TO: app/Services/FileManagerService.php ───────────────────────────

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileManagerService
{
    // ── Read ──────────────────────────────────────────────────────────────────

    /**
     * Return directories, files, and breadcrumbs for the given disk + path.
     */
    public function listContents(string $disk, string $path = ''): array
    {
        $storage = Storage::disk($disk);

        if ($path !== '' && !$storage->directoryExists($path)) {
            throw new \RuntimeException("Directory '{$path}' does not exist on disk '{$disk}'.");
        }

        $directories = collect($storage->directories($path))
            ->map(fn ($dir) => $this->directoryInfo($storage, $dir))
            ->sortBy('name')
            ->values()
            ->toArray();

        $files = collect($storage->files($path))
            ->map(fn ($file) => $this->fileInfo($storage, $file))
            ->sortBy('name')
            ->values()
            ->toArray();

        return [
            'directories' => $directories,
            'files'       => $files,
            'breadcrumbs' => $this->buildBreadcrumbs($path),
            'path'        => $path,
        ];
    }

    // ── Write ─────────────────────────────────────────────────────────────────

    /**
     * Upload a file, auto-renaming on collision.
     */
    public function upload(string $disk, string $path, UploadedFile $file): array
    {
        $storage  = Storage::disk($disk);
        $filename = $this->uniqueFilename($storage, $path, $file->getClientOriginalName());

        $storage->putFileAs($path ?: '/', $file, $filename);

        $fullPath = trim($path . '/' . $filename, '/');

        return [
            'name'      => $filename,
            'path'      => $fullPath,
            'size'      => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'extension' => strtolower($file->getClientOriginalExtension()),
        ];
    }

    /**
     * Create a new directory.
     */
    public function createDirectory(string $disk, string $path): void
    {
        Storage::disk($disk)->makeDirectory($path);
    }

    /**
     * Rename a file or directory.
     */
    public function rename(string $disk, string $oldPath, string $newPath): void
    {
        $storage = Storage::disk($disk);

        if ($storage->directoryExists($oldPath)) {
            $this->moveDirectory($disk, $oldPath, $newPath);
        } else {
            if (!$storage->exists($oldPath)) {
                throw new \RuntimeException("'{$oldPath}' not found.");
            }
            $storage->move($oldPath, $newPath);
        }
    }

    /**
     * Delete one or more files and/or directories.
     */
    public function delete(string $disk, array $paths): void
    {
        $storage = Storage::disk($disk);

        foreach ($paths as $path) {
            if ($storage->directoryExists($path)) {
                $storage->deleteDirectory($path);
            } else {
                $storage->delete($path);
            }
        }
    }

    /**
     * Move files/directories into a destination folder.
     */
    public function move(string $disk, array $paths, string $destination): void
    {
        $storage = Storage::disk($disk);

        foreach ($paths as $path) {
            // Prevent moving a folder into itself or its children
            if ($destination !== '' && str_starts_with($destination . '/', $path . '/')) {
                throw new \RuntimeException("Cannot move '{$path}' into its own subdirectory.");
            }

            $name    = basename($path);
            $newPath = trim($destination . '/' . $name, '/');

            if ($storage->directoryExists($path)) {
                $this->moveDirectory($disk, $path, $newPath);
            } else {
                $storage->move($path, $newPath);
            }
        }
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    private function directoryInfo($storage, string $dir): array
    {
        return [
            'type'          => 'directory',
            'name'          => basename($dir),
            'path'          => $dir,
            'size'          => null,
            'last_modified' => $this->safeLastModified($storage, $dir),
            'mime_type'     => null,
            'extension'     => null,
            'is_image'      => false,
        ];
    }

    private function fileInfo($storage, string $file): array
    {
        $mime = $this->safeMimeType($storage, $file);
        $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        return [
            'type'          => 'file',
            'name'          => basename($file),
            'path'          => $file,
            'size'          => $this->safeSize($storage, $file),
            'last_modified' => $this->safeLastModified($storage, $file),
            'mime_type'     => $mime,
            'extension'     => $ext,
            'is_image'      => str_starts_with($mime ?? '', 'image/'),
        ];
    }

    private function buildBreadcrumbs(string $path): array
    {
        $crumbs = [['name' => 'Root', 'path' => '']];

        if ($path) {
            $parts      = explode('/', $path);
            $cumulative = '';
            foreach ($parts as $part) {
                $cumulative  = trim($cumulative . '/' . $part, '/');
                $crumbs[]    = ['name' => $part, 'path' => $cumulative];
            }
        }

        return $crumbs;
    }

    /**
     * Recursively move a directory.
     */
    private function moveDirectory(string $disk, string $from, string $to): void
    {
        $storage = Storage::disk($disk);
        $storage->makeDirectory($to);

        foreach ($storage->files($from) as $file) {
            $storage->move($file, $to . '/' . basename($file));
        }

        foreach ($storage->directories($from) as $dir) {
            $this->moveDirectory($disk, $dir, $to . '/' . basename($dir));
        }

        $storage->deleteDirectory($from);
    }

    /**
     * Generate a unique filename by appending _1, _2, … on collision.
     */
    private function uniqueFilename($storage, string $path, string $filename): string
    {
        $ext      = pathinfo($filename, PATHINFO_EXTENSION);
        $name     = pathinfo($filename, PATHINFO_FILENAME);
        $fullPath = trim($path . '/' . $filename, '/');

        if (!$storage->exists($fullPath)) {
            return $filename;
        }

        $i = 1;
        do {
            $newName  = $name . '_' . $i . ($ext ? '.' . $ext : '');
            $newPath  = trim($path . '/' . $newName, '/');
            $i++;
        } while ($storage->exists($newPath));

        return $newName;
    }

    // Safe wrappers — some drivers throw on missing files
    private function safeMimeType($storage, string $path): ?string
    {
        try { return $storage->mimeType($path); } catch (\Exception) { return null; }
    }

    private function safeSize($storage, string $path): ?int
    {
        try { return $storage->size($path); } catch (\Exception) { return null; }
    }

    private function safeLastModified($storage, string $path): ?int
    {
        try { return $storage->lastModified($path); } catch (\Exception) { return null; }
    }
}
