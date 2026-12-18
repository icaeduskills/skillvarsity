<?php

// ─── COPY TO: config/file-manager.php ───────────────────────────────────────

return [

    /*
    |--------------------------------------------------------------------------
    | Allowed Storage Disks
    |--------------------------------------------------------------------------
    | These must match keys defined in config/filesystems.php.
    */
    'disks' => ['public_root', 'resources', 'local', 'public'],

    /*
    |--------------------------------------------------------------------------
    | Maximum Upload Size (in kilobytes)
    |--------------------------------------------------------------------------
    */
    'max_upload_size' => (int) env('FILE_MANAGER_MAX_UPLOAD_KB', 10240), // 10 MB

    /*
    |--------------------------------------------------------------------------
    | Forbidden File Extensions
    |--------------------------------------------------------------------------
    | Rejected at upload regardless of MIME type.
    */
    'forbidden_extensions' => [],

    /*
    |--------------------------------------------------------------------------
    | Allowed File Extensions
    |--------------------------------------------------------------------------
    | Leave empty [] to allow all types (minus forbidden above).
    | Or specify a strict allow-list: ['jpg', 'png', 'pdf', 'docx'].
    */
    'allowed_extensions' => [],

    /*
    |--------------------------------------------------------------------------
    | Route Middleware
    |--------------------------------------------------------------------------
    */
    'route_middleware' => ['web', 'auth'],

    /*
    |--------------------------------------------------------------------------
    | Route Prefix
    |--------------------------------------------------------------------------
    */
    'route_prefix' => 'file-manager',

];
