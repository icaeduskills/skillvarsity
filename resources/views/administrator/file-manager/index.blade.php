@extends('administrator.layouts.admin')

@section('style')
    <style>
        .fm-card {
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .fm-item {
            cursor: pointer;
            transition: background-color 0.15s ease-in-out;
        }

        .fm-item:hover {
            background-color: rgba(105, 108, 255, 0.08) !important;
        }

        .fm-icon {
            font-size: 2.2rem;
            vertical-align: middle;
        }

        .fm-icon-folder {
            color: #ffab00;
        }

        .fm-icon-file {
            color: #8592a3;
        }

        .fm-icon-code {
            color: #696cff;
        }

        .fm-icon-image {
            color: #03c3ec;
        }

        .fm-icon-config {
            color: #ff3e1d;
        }

        .breadcrumb-item a {
            font-weight: 500;
            color: #696cff;
        }

        .breadcrumb-item.active {
            color: #566a7f;
        }

        #editor-container {
            width: 100%;
            height: 500px;
            border: 1px solid #d9dee3;
            border-radius: 6px;
        }

        .file-preview-img {
            max-width: 100%;
            max-height: 400px;
            object-fit: contain;
            border: 1px solid #d9dee3;
            border-radius: 6px;
            display: block;
            margin: 0 auto;
        }

        .search-bar-container {
            max-width: 300px;
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Error & Success Messages -->
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session()->has('message'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session()->get('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Root Toggle Navigation -->
            <div class="card mb-4 fm-card">
                <div class="card-body p-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold me-2">Selected Root:</span>
                            <a href="{{ route('admin-file-manager', ['root' => 'public']) }}"
                                class="btn btn-outline-primary {{ $root === 'public' ? 'active' : '' }}">
                                <i class="bx bx-globe me-1"></i> Public Folder
                            </a>
                            <a href="{{ route('admin-file-manager', ['root' => 'resources']) }}"
                                class="btn btn-outline-primary {{ $root === 'resources' ? 'active' : '' }}">
                                <i class="bx bx-code-alt me-1"></i> Resources Folder
                            </a>
                        </div>
                        <div>
                            <span class="text-muted small">Base Path:
                                <code>{{ $root === 'public' ? 'public/' : 'resources/' }}</code></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Directory Explorer Card -->
            <div class="card fm-card shadow-sm">
                <div
                    class="card-header border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 p-3">
                    <!-- Breadcrumbs & Directory Title -->
                    <div class="d-flex flex-column">
                        <h5 class="mb-1 d-flex align-items-center gap-2">
                            <i class="bx bx-folder-open text-primary fs-3"></i>
                            Explorer
                        </h5>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 py-0 small">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin-file-manager', ['root' => $root, 'path' => '']) }}">
                                        Root ({{ $root }})
                                    </a>
                                </li>
                                @foreach ($breadcrumbs as $crumb)
                                    <li class="breadcrumb-item {{ $loop->last ? 'active' : '' }}" {!! $loop->last ? 'aria-current="page"' : '' !!}>
                                        @if (!$loop->last)
                                            <a
                                                href="{{ route('admin-file-manager', ['root' => $root, 'path' => $crumb['path']]) }}">
                                                {{ $crumb['name'] }}
                                            </a>
                                        @else
                                            {{ $crumb['name'] }}
                                        @endif
                                    </li>
                                @endforeach
                            </ol>
                        </nav>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <div class="input-group search-bar-container">
                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                            <input type="text" id="fm-search" class="form-control" placeholder="Filter current files..." />
                        </div>
                        @if ($path)
                            @php
                                $parentPath = dirname($path);
                                if ($parentPath === '.' || $parentPath === '/' || $parentPath === '\\') {
                                    $parentPath = '';
                                }
                            @endphp
                            <a href="{{ route('admin-file-manager', ['root' => $root, 'path' => $parentPath]) }}"
                                class="btn btn-secondary">
                                <i class="bx bx-left-arrow-alt me-1"></i> Up
                            </a>
                        @endif
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#createFileModal">
                            <i class="bx bx-file-blank me-1"></i> New File
                        </button>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#createFolderModal">
                            <i class="bx bx-folder-plus me-1"></i> New Folder
                        </button>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal"
                            data-bs-target="#uploadFileModal">
                            <i class="bx bx-upload me-1"></i> Upload
                        </button>
                    </div>
                </div>

                <!-- Content Explorer List/Table -->
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover align-middle mb-0" id="fm-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Size</th>
                                <th>Permissions</th>
                                <th>Last Modified</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @if (empty($directories) && empty($files))
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bx bx-folder-open fs-1 d-block mb-2 text-light"></i>
                                        Empty directory. Create a file or upload image to get started.
                                    </td>
                                </tr>
                            @else
                                <!-- Directories -->
                                @foreach ($directories as $dir)
                                    <tr class="fm-item"
                                        onclick="window.location='{{ route('admin-file-manager', ['root' => $root, 'path' => $dir['path']]) }}'">
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="bx bxs-folder fm-icon fm-icon-folder"></i>
                                                <span class="fw-semibold text-heading">{{ $dir['name'] }}</span>
                                            </div>
                                        </td>
                                        <td>—</td>
                                        <td><code>{{ $dir['perms'] }}</code></td>
                                        <td class="small text-muted">{{ $dir['last_modified'] }}</td>
                                        <!-- <td class="text-end" onclick="event.stopPropagation();">
                                                                            <button type="button" class="btn btn-icon btn-outline-danger btn-sm delete-btn" data-path="{{ $dir['path'] }}" data-name="{{ $dir['name'] }}">
                                                                                <i class="bx bx-trash"></i>
                                                                            </button>
                                                                        </td> -->
                                    </tr>
                                @endforeach

                                <!-- Files -->
                                @foreach ($files as $file)
                                    <tr class="fm-item">
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if ($file['is_image'])
                                                    <i class="bx bxs-file-image fm-icon fm-icon-image"></i>
                                                @elseif ($file['is_editable'])
                                                    <i class="bx bxs-file-css fm-icon fm-icon-code"></i>
                                                @elseif (str_ends_with($file['name'], '.json') || str_ends_with($file['name'], '.env') || str_ends_with($file['name'], '.yml') || str_ends_with($file['name'], '.yaml'))
                                                    <i class="bx bxs-cog fm-icon fm-icon-config"></i>
                                                @else
                                                    <i class="bx bxs-file fm-icon fm-icon-file"></i>
                                                @endif
                                                <span class="text-body fw-medium">{{ $file['name'] }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $file['size'] }}</td>
                                        <td><code>{{ $file['perms'] }}</code></td>
                                        <td class="small text-muted">{{ $file['last_modified'] }}</td>
                                        <td class="text-end">
                                            @if ($file['is_image'])
                                                @if ($file['url'])
                                                    <button type="button" class="btn btn-icon btn-outline-info btn-sm view-image-btn"
                                                        data-url="{{ $file['url'] }}" data-name="{{ $file['name'] }}">
                                                        <i class="bx bx-show"></i>
                                                    </button>
                                                @endif
                                            @endif

                                            @if ($file['is_editable'])
                                                <button type="button" class="btn btn-icon btn-outline-primary btn-sm edit-file-btn"
                                                    data-path="{{ $file['path'] }}" data-name="{{ $file['name'] }}">
                                                    <i class="bx bx-edit-alt"></i>
                                                </button>
                                            @endif

                                            <!-- <button type="button" class="btn btn-icon btn-outline-danger btn-sm delete-btn"
                                                                        data-path="{{ $file['path'] }}" data-name="{{ $file['name'] }}">
                                                                        <i class="bx bx-trash"></i>
                                                                    </button> -->
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODALS ================= -->

    <!-- Create File Modal -->
    <div class="modal fade" id="createFileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" action="{{ route('admin-file-manager-create-file') }}" method="POST">
                @csrf
                <input type="hidden" name="root" value="{{ $root }}" />
                <input type="hidden" name="path" value="{{ $path }}" />
                <div class="modal-header">
                    <h5 class="modal-title">Create New File</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="filename" class="form-label">Filename</label>
                        <input type="text" id="filename" name="filename" class="form-control" placeholder="example.html"
                            required />
                        <div class="form-text">Allowed letters, numbers, dots, hyphens and underscores.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create File</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Create Folder Modal -->
    <div class="modal fade" id="createFolderModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" action="{{ route('admin-file-manager-create-folder') }}" method="POST">
                @csrf
                <input type="hidden" name="root" value="{{ $root }}" />
                <input type="hidden" name="path" value="{{ $path }}" />
                <div class="modal-header">
                    <h5 class="modal-title">Create New Folder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="foldername" class="form-label">Folder Name</label>
                        <input type="text" id="foldername" name="foldername" class="form-control" placeholder="assets"
                            required />
                        <div class="form-text">Allowed letters, numbers, hyphens and underscores.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Folder</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Upload File Modal -->
    <div class="modal fade" id="uploadFileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" action="{{ route('admin-file-manager-upload') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="root" value="{{ $root }}" />
                <input type="hidden" name="path" value="{{ $path }}" />
                <div class="modal-header">
                    <h5 class="modal-title">Upload Files</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="files" class="form-label">Choose Files</label>
                        <input class="form-control" type="file" id="files" name="files[]" multiple required />
                        <div class="form-text">Supports multiple uploads. Only media files (images, audio, video) and
                            document files (pdf, docx, txt, xlsx, etc.) are allowed. Execution files are strictly blocked.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Upload</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" action="#" method="POST">
                @csrf
                <input type="hidden" name="root" value="{{ $root }}" />
                <input type="hidden" name="path" id="delete-item-path" value="" />
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="delete-item-name"></strong>?</p>
                    <p class="text-danger mb-0"><small><strong>Warning:</strong> This action is permanent and cannot be
                            undone.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Item</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit File Code Editor Modal -->
    <div class="modal fade" id="editFileModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bx bx-edit text-primary fs-3"></i>
                        <h5 class="modal-title mb-0">Edit File: <code id="edit-filename">filename</code></h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="save-status-indicator" class="alert alert-success d-none m-2 py-2" role="alert">
                        File saved successfully.
                    </div>
                    <div id="editor-container"></div>
                </div>
                <div class="modal-footer border-top p-2 d-flex justify-content-between">
                    <div class="text-muted small ms-2">
                        <span id="editor-info">Theme: chrome | Press <strong>Ctrl+S</strong> to Save</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="save-editor-btn">
                            <i class="bx bx-save me-1"></i> Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Image Lightbox Modal -->
    <div class="modal fade" id="viewImageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="image-title">Preview Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center bg-light">
                    <img src="" id="preview-img" class="file-preview-img" alt="Preview Image" />
                </div>
                <div class="modal-footer">
                    <a href="" id="preview-img-download" class="btn btn-primary" download>
                        <i class="bx bx-download me-1"></i> Download
                    </a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <!-- Ace Editor CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.12.5/ace.js" type="text/javascript" charset="utf-8"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.12.5/ext-modelist.min.js" type="text/javascript"
        charset="utf-8"></script>

    <script>
        $(document).ready(function () {
            // Realtime search / filter inside the folder
            $('#fm-search').on('keyup', function () {
                let value = $(this).val().toLowerCase();
                $('#fm-table tbody tr').each(function () {
                    // If it is the empty directory row, ignore
                    if ($(this).find('td').length === 1 && $(this).find('td').hasClass('text-center')) {
                        return;
                    }
                    let text = $(this).find('td:first-child').text().toLowerCase();
                    $(this).toggle(text.indexOf(value) > -1);
                });
            });

            // Delete confirmation modal handler
            $('.delete-btn').on('click', function (e) {
                e.stopPropagation();
                let path = $(this).data('path');
                let name = $(this).data('name');
                $('#delete-item-path').val(path);
                $('#delete-item-name').text(name);
                $('#deleteModal').modal('show');
            });

            // View image modal handler
            $('.view-image-btn').on('click', function (e) {
                e.stopPropagation();
                let url = $(this).data('url');
                let name = $(this).data('name');
                $('#image-title').text(name);
                $('#preview-img').attr('src', url);
                $('#preview-img-download').attr('href', url);
                $('#viewImageModal').modal('show');
            });

            // Initialize Ace Editor
            let editor = null;
            let currentEditingPath = '';

            if (document.getElementById('editor-container')) {
                editor = ace.edit("editor-container");
                editor.setTheme("ace/theme/chrome");
                editor.setFontSize(14);
                editor.setShowPrintMargin(false);
                editor.setOption("enableBasicAutocompletion", true);
            }

            // Open edit modal and load file
            $('.edit-file-btn').on('click', function (e) {
                e.stopPropagation();
                let path = $(this).data('path');
                let name = $(this).data('name');
                currentEditingPath = path;

                // Show loading state or modal
                $('#edit-filename').text(name);
                $('#save-status-indicator').addClass('d-none');

                // Load file content via AJAX
                $.ajax({
                    url: "{{ route('admin-file-manager-edit') }}",
                    type: 'GET',
                    data: {
                        root: "{{ $root }}",
                        path: path
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#editFileModal').modal('show');

                            // Set editor value
                            editor.setValue(response.content, -1);

                            // Detect and set syntax mode
                            let modelist = ace.require("ace/ext/modelist");
                            let mode = modelist.getModeForPath(name).mode;
                            editor.session.setMode(mode);

                            // Adjust layout
                            editor.resize();
                        } else {
                            alert(response.message || 'Error loading file.');
                        }
                    },
                    error: function (xhr) {
                        let err = xhr.responseJSON;
                        alert(err.message || 'Error loading file content.');
                    }
                });
            });

            // AJAX Save File Function
            function saveCurrentFile() {
                if (!editor || !currentEditingPath) return;

                let fileContent = editor.getValue();
                let saveBtn = $('#save-editor-btn');

                saveBtn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i> Saving...');

                $.ajax({
                    url: "{{ route('admin-file-manager-save') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        root: "{{ $root }}",
                        path: currentEditingPath,
                        content: fileContent
                    },
                    success: function (response) {
                        saveBtn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Save Changes');
                        if (response.success) {
                            $('#save-status-indicator').removeClass('d-none').addClass('alert-success').text(response.message);
                            setTimeout(function () {
                                $('#save-status-indicator').addClass('d-none');
                            }, 3000);
                        } else {
                            $('#save-status-indicator').removeClass('d-none').addClass('alert-danger').text(response.message);
                        }
                    },
                    error: function (xhr) {
                        saveBtn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Save Changes');
                        let err = xhr.responseJSON;
                        $('#save-status-indicator').removeClass('d-none').addClass('alert-danger').text(err.message || 'Error saving file.');
                    }
                });
            }

            // Save on button click
            $('#save-editor-btn').on('click', function () {
                saveCurrentFile();
            });

            // Save on Ctrl+S keyboard shortcut
            $(window).bind('keydown', function (event) {
                if (event.ctrlKey || event.metaKey) {
                    switch (String.fromCharCode(event.which).toLowerCase()) {
                        case 's':
                            event.preventDefault();
                            if ($('#editFileModal').hasClass('show')) {
                                saveCurrentFile();
                            }
                            break;
                    }
                }
            });

            // Handle URL parameter automatic file opening (if redirects to edit a file)
            @if(request()->has('open'))
                let openFile = "{{ request()->get('open') }}";
                let openItem = $('.edit-file-btn[data-name="' + openFile + '"]');
                if (openItem.length > 0) {
                    openItem.click();
                } else {
                    // If it's an image
                    let imageItem = $('.view-image-btn[data-name="' + openFile + '"]');
                    if (imageItem.length > 0) {
                        imageItem.click();
                    }
                }
            @endif
                    });
    </script>
@endsection