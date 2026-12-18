<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;

class FileManagerController extends Controller
{
    private function getSafePath($root, $path)
    {
        if (!in_array($root, ['resources', 'public'])) {
            $root = 'public';
        }

        $basePath = ($root === 'public') ? public_path() : base_path('resources');
        $realBase = realpath($basePath);

        if ($realBase === false) {
            abort(500, 'Base directory does not exist.');
        }

        $targetPath = $realBase;
        if (!empty($path)) {
            $path = ltrim($path, '/\\');
            $targetPath = $realBase . DIRECTORY_SEPARATOR . $path;
        }

        $canonicalPath = $this->canonicalizePath($targetPath);

        if (strpos($canonicalPath, $realBase) !== 0) {
            abort(403, 'Unauthorized directory access.');
        }

        return $canonicalPath;
    }

    private function canonicalizePath($path)
    {
        $path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
        $parts = explode(DIRECTORY_SEPARATOR, $path);
        $safeParts = [];

        $isAbsolute = false;
        if (isset($parts[0]) && (str_ends_with($parts[0], ':') || $parts[0] === '')) {
            $isAbsolute = true;
        }

        foreach ($parts as $part) {
            if ($part === '' || $part === '.') {
                continue;
            }
            if ($part === '..') {
                if (count($safeParts) > 0) {
                    array_pop($safeParts);
                }
            } else {
                $safeParts[] = $part;
            }
        }

        $prefix = '';
        if ($isAbsolute && isset($parts[0]) && str_ends_with($parts[0], ':')) {
            $prefix = $parts[0] . DIRECTORY_SEPARATOR;
            if (isset($safeParts[0]) && $safeParts[0] === $parts[0]) {
                array_shift($safeParts);
            }
        } elseif ($isAbsolute) {
            $prefix = DIRECTORY_SEPARATOR;
        }

        return $prefix . implode(DIRECTORY_SEPARATOR, $safeParts);
    }

    private function isEditable($filename)
    {
        $editableExtensions = ['php', 'html', 'css', 'js', 'json', 'txt', 'md', 'xml', 'yaml', 'yml', 'env', 'blade', 'ini', 'htaccess', 'svg'];

        if (in_array(strtolower($filename), ['.env', '.htaccess', 'artisan'])) {
            return true;
        }

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (str_ends_with(strtolower($filename), '.blade.php')) {
            return true;
        }

        return in_array($ext, $editableExtensions);
    }

    private function isImage($filename)
    {
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp', 'ico', 'bmp'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return in_array($ext, $imageExtensions);
    }

    public function index(Request $request)
    {
        $root = $request->input('root', 'public');
        if (!in_array($root, ['resources', 'public'])) {
            $root = 'public';
        }
        $path = $request->input('path', '');

        $fullPath = $this->getSafePath($root, $path);

        if (!File::exists($fullPath)) {
            abort(404, 'Directory or file does not exist.');
        }

        if (File::isFile($fullPath)) {
            // If it's a file, we direct to parent directory and auto-open it
            $filename = basename($fullPath);
            $parentPath = trim(dirname($path), '/\\');
            return redirect()->route('admin-file-manager', [
                'root' => $root,
                'path' => $parentPath,
                'open' => $filename
            ]);
        }

        // List directories and files
        $directoriesRaw = File::directories($fullPath);
        $filesRaw = File::files($fullPath);

        $directories = [];
        foreach ($directoriesRaw as $dir) {
            $dirName = basename($dir);
            $relPath = trim($path . '/' . $dirName, '/');
            $directories[] = [
                'name' => $dirName,
                'path' => $relPath,
                'last_modified' => date('Y-m-d H:i:s', File::lastModified($dir)),
                'perms' => substr(sprintf('%o', fileperms($dir)), -4)
            ];
        }

        $files = [];
        foreach ($filesRaw as $file) {
            $fileName = basename($file);
            $relPath = trim($path . '/' . $fileName, '/');
            $size = File::size($file);

            // Format size
            if ($size >= 1048576) {
                $formattedSize = number_format($size / 1048576, 2) . ' MB';
            } elseif ($size >= 1024) {
                $formattedSize = number_format($size / 1024, 2) . ' KB';
            } else {
                $formattedSize = $size . ' Bytes';
            }

            $files[] = [
                'name' => $fileName,
                'path' => $relPath,
                'size' => $formattedSize,
                'last_modified' => date('Y-m-d H:i:s', File::lastModified($file)),
                'perms' => substr(sprintf('%o', fileperms($file)), -4),
                'is_editable' => $this->isEditable($fileName),
                'is_image' => $this->isImage($fileName),
                'url' => ($root === 'public') ? asset($relPath) : null
            ];
        }

        // Build breadcrumbs
        $breadcrumbs = [];
        $parts = array_filter(explode('/', str_replace('\\', '/', $path)));
        $currentPartPath = '';
        foreach ($parts as $part) {
            $currentPartPath = trim($currentPartPath . '/' . $part, '/');
            $breadcrumbs[] = [
                'name' => $part,
                'path' => $currentPartPath
            ];
        }

        return view('administrator.file-manager.index', compact('root', 'path', 'directories', 'files', 'breadcrumbs'));
    }

    public function editFile(Request $request)
    {
        $root = $request->input('root');
        $path = $request->input('path');

        $fullPath = $this->getSafePath($root, $path);

        if (!File::exists($fullPath) || !File::isFile($fullPath)) {
            return response()->json(['success' => false, 'message' => 'File not found.'], 404);
        }

        if (!$this->isEditable(basename($fullPath))) {
            return response()->json(['success' => false, 'message' => 'This file type is not editable.'], 400);
        }

        $content = File::get($fullPath);

        return response()->json([
            'success' => true,
            'filename' => basename($fullPath),
            'path' => $path,
            'content' => $content
        ]);
    }

    public function saveFile(Request $request)
    {
        $root = $request->input('root');
        $path = $request->input('path');
        $content = $request->input('content', '');

        $fullPath = $this->getSafePath($root, $path);

        if (!File::exists($fullPath) || !File::isFile($fullPath)) {
            return response()->json(['success' => false, 'message' => 'File not found.'], 404);
        }

        if (!$this->isEditable(basename($fullPath))) {
            return response()->json(['success' => false, 'message' => 'This file type is not editable.'], 400);
        }

        if (!is_writable($fullPath)) {
            return response()->json(['success' => false, 'message' => 'File is not writable. Check permissions.'], 403);
        }

        File::put($fullPath, $content);

        return response()->json([
            'success' => true,
            'message' => 'File saved successfully.'
        ]);
    }

    public function createFile(Request $request)
    {
        $root = $request->input('root');
        $path = $request->input('path', '');
        $filename = $request->input('filename');

        if (empty($filename)) {
            return redirect()->back()->withErrors(['message' => 'Filename is required.']);
        }

        // Sanitize filename: avoid bad characters
        $filename = preg_replace('/[^a-zA-Z0-9\._-]/', '', $filename);

        if (empty($filename)) {
            return redirect()->back()->withErrors(['message' => 'Invalid filename.']);
        }

        $fullDirPath = $this->getSafePath($root, $path);
        $fullFilePath = $fullDirPath . DIRECTORY_SEPARATOR . $filename;

        // Perform safety check on final filepath
        $this->getSafePath($root, trim($path . '/' . $filename, '/'));

        if (File::exists($fullFilePath)) {
            return redirect()->back()->withErrors(['message' => 'A file or folder with this name already exists.']);
        }

        File::put($fullFilePath, '');

        return redirect()->route('admin-file-manager', ['root' => $root, 'path' => $path])
            ->with('message', 'File "' . $filename . '" created successfully.');
    }

    public function createFolder(Request $request)
    {
        $root = $request->input('root');
        $path = $request->input('path', '');
        $foldername = $request->input('foldername');

        if (empty($foldername)) {
            return redirect()->back()->withErrors(['message' => 'Folder name is required.']);
        }

        // Sanitize foldername
        $foldername = preg_replace('/[^a-zA-Z0-9_-]/', '', $foldername);

        if (empty($foldername)) {
            return redirect()->back()->withErrors(['message' => 'Invalid folder name.']);
        }

        $fullDirPath = $this->getSafePath($root, $path);
        $newDirPath = $fullDirPath . DIRECTORY_SEPARATOR . $foldername;

        // Safety check
        $this->getSafePath($root, trim($path . '/' . $foldername, '/'));

        if (File::exists($newDirPath)) {
            return redirect()->back()->withErrors(['message' => 'A folder or file with this name already exists.']);
        }

        File::makeDirectory($newDirPath, 0755, true);

        return redirect()->route('admin-file-manager', ['root' => $root, 'path' => $path])
            ->with('message', 'Folder "' . $foldername . '" created successfully.');
    }

    // public function deleteItem(Request $request)
    // {
    //     $root = $request->input('root');
    //     $path = $request->input('path');

    //     if (empty($path)) {
    //         return redirect()->back()->withErrors(['message' => 'Cannot delete the root directory.']);
    //     }

    //     $fullPath = $this->getSafePath($root, $path);

    //     if (!File::exists($fullPath)) {
    //         return redirect()->back()->withErrors(['message' => 'Item does not exist.']);
    //     }

    //     $itemName = basename($fullPath);
    //     $parentPath = trim(dirname($path), '/\\');

    //     if (File::isDirectory($fullPath)) {
    //         File::deleteDirectory($fullPath);
    //         $message = 'Folder "' . $itemName . '" deleted successfully.';
    //     } else {
    //         File::delete($fullPath);
    //         $message = 'File "' . $itemName . '" deleted successfully.';
    //     }

    //     return redirect()->route('admin-file-manager', ['root' => $root, 'path' => $parentPath])
    //         ->with('message', $message);
    // }

    public function uploadFile(Request $request)
    {
        $root = $request->input('root');
        $path = $request->input('path', '');

        if (!$request->hasFile('files')) {
            return redirect()->back()->withErrors(['message' => 'No files were uploaded.']);
        }

        $fullDirPath = $this->getSafePath($root, $path);

        if (!is_writable($fullDirPath)) {
            return redirect()->back()->withErrors(['message' => 'Target directory is not writable.']);
        }

        $allowedExtensions = [
            // Images
            'jpg',
            'jpeg',
            'png',
            'gif',
            'svg',
            'webp',
            'ico',
            'bmp',
            // Videos
            'mp4',
            'webm',
            'ogv',
            'avi',
            'mov',
            // Audio
            'mp3',
            'wav',
            'ogg',
            'wma',
            // Documents / Docs
            'pdf',
            'doc',
            'docx',
            'xls',
            'xlsx',
            'ppt',
            'pptx',
            'txt',
            'csv',
            'rtf',
            'odt',
            'ods',
            'odp'
        ];

        $uploadedCount = 0;
        $errors = [];

        foreach ($request->file('files') as $file) {
            if ($file->isValid()) {
                $originalName = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());

                if (empty($ext) || !in_array($ext, $allowedExtensions)) {
                    $errors[] = 'File "' . $originalName . '" is blocked. Only media files and document files are allowed.';
                    continue;
                }

                // Prevent double extension attacks (e.g. exploit.php.jpg) by replacing extra dots
                $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
                $nameWithoutExt = str_replace('.', '_', $nameWithoutExt);
                $cleanName = preg_replace('/[^a-zA-Z0-9_-]/', '', $nameWithoutExt) . '.' . $ext;

                if (empty($cleanName) || $cleanName === '.' . $ext) {
                    $cleanName = time() . '_' . Str::random(5) . '.' . $ext;
                }

                $file->move($fullDirPath, $cleanName);
                $uploadedCount++;
            }
        }

        if (count($errors) > 0) {
            if ($uploadedCount > 0) {
                return redirect()->route('admin-file-manager', ['root' => $root, 'path' => $path])
                    ->with('message', $uploadedCount . ' file(s) uploaded successfully.')
                    ->withErrors($errors);
            }
            return redirect()->back()->withErrors($errors);
        }

        return redirect()->route('admin-file-manager', ['root' => $root, 'path' => $path])
            ->with('message', $uploadedCount . ' file(s) uploaded successfully.');
    }
}
