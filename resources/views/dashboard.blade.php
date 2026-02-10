<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin - CloudStorage</title>
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --bs-primary: #FFD700;
            --bs-secondary: #001F3F;
            --gradient-primary: linear-gradient(135deg, #FFD700 0%, #001F3F 100%);
            --gradient-gold: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            --gradient-blue: linear-gradient(135deg, #001F3F 0%, #0056b3 100%);
        }
        
        .bg-gradient-primary {
            background: var(--gradient-primary) !important;
        }
        
        .bg-gradient-gold {
            background: var(--gradient-gold) !important;
        }
        
        .text-gold {
            color: #FFD700 !important;
        }
        
        .border-gold {
            border-color: #FFD700 !important;
        }
        
        body {
            background: var(--gradient-blue);
            min-height: 100vh;
        }
        
        .navbar {
            background: rgba(0, 31, 63, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--bs-primary);
        }
        
        .stat-card {
            background: rgba(33, 37, 41, 0.9);
            border-radius: 20px;
            border: 2px solid rgba(255, 215, 0, 0.2);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            border-color: var(--bs-primary);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.2);
        }
        
        .section-card {
            background: rgba(33, 37, 41, 0.9);
            border-radius: 20px;
            border: 2px solid rgba(255, 215, 0, 0.2);
            backdrop-filter: blur(10px);
            height: 100%;
        }
        
        .folder-card, .file-item {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .folder-card:hover, .file-item:hover {
            background: rgba(255, 215, 0, 0.1);
            border-color: var(--bs-primary);
            transform: translateY(-3px);
        }
        
        .file-item.dragging {
            opacity: 0.5;
            border: 2px dashed #FFD700 !important;
        }
        
        .folder-card.drag-over {
            border: 2px solid #28a745 !important;
            background: rgba(40, 167, 69, 0.1) !important;
        }
        
        .modal-content {
            background: rgba(33, 37, 41, 0.95);
            backdrop-filter: blur(20px);
            border: 2px solid var(--bs-primary);
        }
        
        .modal-header {
            background: var(--gradient-gold);
            color: var(--bs-secondary);
        }
        
        .btn-close-white {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        
        .alert {
            border-radius: 15px;
            border: none;
            backdrop-filter: blur(10px);
        }
        
        /* Custom scrollbar */
        .custom-scrollbar {
            scrollbar-width: thin;
            scrollbar-color: #FFD700 rgba(255, 255, 255, 0.05);
        }
        
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: var(--gradient-gold);
            border-radius: 10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .stat-card {
                margin-bottom: 1rem;
            }
            
            .btn-group-action {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .btn-group-action .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="bi bi-cloud-arrow-up-fill text-gold me-2"></i>
                <span class="text-gold">CloudStorage</span>
                <small class="text-light ms-2">Admin</small>
            </a>
            
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <button class="btn btn-outline-warning dropdown-toggle d-flex align-items-center" 
                            type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-2"></i>
                        <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="dropdown-item p-0">
                                @csrf
                                <button type="submit" class="btn btn-link text-decoration-none w-100 text-start">
                                    <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid px-4 py-4">
        <!-- Alerts -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Stats Section -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-gradient-gold p-3 rounded-circle me-3">
                            <i class="bi bi-folder-fill fs-3 text-secondary"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 text-light">Dossiers</h5>
                            <h2 class="mb-0 text-gold fw-bold">{{ $folders->count() }}</h2>
                        </div>
                    </div>
                    <p class="text-muted mb-0">Total des dossiers créés</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="stat-card p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-gradient-primary p-3 rounded-circle me-3">
                            <i class="bi bi-file-earmark-fill fs-3 text-light"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 text-light">Fichiers</h5>
                            <h2 class="mb-0 text-gold fw-bold">{{ $files->count() }}</h2>
                        </div>
                    </div>
                    <p class="text-muted mb-0">Fichiers à la racine</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="stat-card p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-gradient-blue p-3 rounded-circle me-3">
                            <i class="bi bi-hdd-fill fs-3 text-light"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 text-light">Stockage</h5>
                            <h2 class="mb-0 text-gold fw-bold">
                                {{ number_format($files->sum('size') / 1024 / 1024, 2) }} MB
                            </h2>
                        </div>
                    </div>
                    <p class="text-muted mb-0">Espace disque utilisé</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex flex-wrap gap-3 mb-4 btn-group-action">
            <button class="btn btn-warning fw-bold px-4 py-3" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-cloud-upload-fill me-2"></i>Upload Fichiers
            </button>
            <button class="btn btn-outline-warning fw-bold px-4 py-3" data-bs-toggle="modal" data-bs-target="#folderModal">
                <i class="bi bi-folder-plus me-2"></i>Nouveau Dossier
            </button>
            <a href="{{ route('student.index') }}" class="btn btn-outline-info fw-bold px-4 py-3">
                <i class="bi bi-eye me-2"></i>Voir Espace Élève
            </a>
        </div>

        <!-- Main Content -->
        <div class="row g-4">
            <!-- Folders Section -->
            <div class="col-lg-6">
                <div class="section-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="text-gold mb-0">
                            <i class="bi bi-folder-fill me-2"></i>Dossiers
                        </h3>
                        <span class="badge bg-gradient-gold text-secondary px-3 py-2 fw-bold">
                            {{ $folders->count() }}
                        </span>
                    </div>
                    
                    <div class="row g-3 custom-scrollbar" style="max-height: 500px; overflow-y: auto;">
                        @forelse($folders as $folder)
                        <div class="col-sm-6 col-md-4 col-lg-6 col-xl-4">
                            <div class="folder-card rounded-3 p-3 drop-zone position-relative" 
                                 data-folder-id="{{ $folder->id }}"
                                 onclick="window.location.href='{{ route('folders.show', $folder->id) }}'">
                                <div class="position-absolute top-0 end-0 m-1 d-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-info" 
                                            onclick="event.stopPropagation(); downloadFolder({{ $folder->id }})"
                                            title="Télécharger le dossier">
                                        <i class="bi bi-download"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="event.stopPropagation(); deleteFolder({{ $folder->id }})"
                                            title="Supprimer le dossier">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <div class="text-center">
                                    <i class="bi bi-folder-fill fs-1 text-gold mb-2"></i>
                                    <h6 class="text-light mb-1">{{ $folder->name }}</h6>
                                    <small class="text-muted">
                                        <i class="bi bi-files me-1"></i>
                                        {{ $folder->files_count ?? $folder->files->count() }} fichiers
                                    </small>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-folder-x fs-1 text-gold mb-3"></i>
                            <p class="text-light mb-0">Aucun dossier créé</p>
                            <small class="text-muted">Créez votre premier dossier</small>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Files Section -->
            <div class="col-lg-6">
                <div class="section-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="text-gold mb-0">
                            <i class="bi bi-file-earmark-fill me-2"></i>Fichiers (Racine)
                        </h3>
                        <span class="badge bg-gradient-gold text-secondary px-3 py-2 fw-bold">
                            {{ $files->count() }}
                        </span>
                    </div>
                    
                    <div class="custom-scrollbar" style="max-height: 500px; overflow-y: auto;">
                        @forelse($files as $file)
                        <div class="file-item rounded-3 p-3 mb-3" draggable="true" data-file-id="{{ $file->id }}">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-file-earmark-fill fs-2 text-gold me-3"></i>
                                    <div>
                                        <h6 class="text-light mb-1">{{ $file->name }}</h6>
                                        <div class="d-flex gap-3">
                                            <small class="text-muted">
                                                <i class="bi bi-calendar me-1"></i>
                                                {{ $file->created_at->format('d/m/Y') }}
                                            </small>
                                            <small class="text-muted">
                                                <i class="bi bi-hdd me-1"></i>
                                                {{ number_format($file->size / 1024, 2) }} KB
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('view', $file->id) }}" class="btn btn-sm btn-outline-warning" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('download', $file->id) }}" class="btn btn-sm btn-outline-success" title="Télécharger">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <button onclick="deleteFile({{ $file->id }})" 
                                            class="btn btn-sm btn-outline-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5">
                            <i class="bi bi-inbox-fill fs-1 text-gold mb-3"></i>
                            <p class="text-light mb-0">Aucun fichier à la racine</p>
                            <small class="text-muted">Les fichiers déplacés dans des dossiers n'apparaissent pas ici</small>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-cloud-upload-fill me-2"></i>Upload Fichiers
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label text-gold fw-bold">Sélectionner les fichiers</label>
                            <input type="file" name="files[]" class="form-control" multiple required 
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.gif,.zip,.rar,.mp3,.mp4,.avi,.mov,.txt,.php,.js,.html,.css">
                            <div class="form-text text-muted">
                                Formats acceptés : PDF, Word, Excel, PowerPoint, Images, Archives, Audio, Vidéo, Code
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-gold fw-bold">Dossier (optionnel)</label>
                            <select name="folder_id" class="form-select">
                                <option value="">Racine</option>
                                @foreach($folders as $folder)
                                <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 fw-bold py-2">
                            <i class="bi bi-upload me-2"></i>Uploader
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Folder Modal -->
    <div class="modal fade" id="folderModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-folder-plus me-2"></i>Nouveau Dossier
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('folders.create') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label text-gold fw-bold">Nom du dossier</label>
                            <input type="text" name="name" class="form-control" 
                                   placeholder="Ex: Documents, Photos, Cours..." required>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 fw-bold py-2">
                            <i class="bi bi-check-circle me-2"></i>Créer le dossier
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // ============================================
    // CONFIGURATION GLOBALE
    // ============================================
    const APP_URL = '{{ url("/") }}';
    console.log('Dashboard - App URL:', APP_URL);

    // ============================================
    // FONCTIONS AJAX
    // ============================================
    async function apiRequest(endpoint, method = 'GET', data = null) {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const url = APP_URL + endpoint;
            
            const options = {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            };
            
            if (data && (method === 'POST' || method === 'PUT' || method === 'DELETE')) {
                options.body = JSON.stringify(data);
            }
            
            const response = await fetch(url, options);
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            
            return await response.json();
            
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }

    // ============================================
    // FONCTIONS PRINCIPALES
    // ============================================
    async function moveFile(fileId, folderId) {
        if (!confirm('Déplacer ce fichier dans ce dossier ?')) return;
        
        try {
            const data = await apiRequest(`/move-file/${fileId}`, 'POST', {
                folder_id: folderId
            });
            
            if (data.success) {
                alert('Fichier déplacé avec succès');
                location.reload();
            } else {
                alert(data.message || 'Erreur lors du déplacement');
            }
            
        } catch (error) {
            console.error('Move File Error:', error);
            alert('Erreur lors du déplacement');
        }
    }

    async function deleteFile(fileId) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer ce fichier ?')) return;
        
        try {
            const data = await apiRequest(`/delete-file/${fileId}`, 'DELETE');
            
            if (data.success) {
                alert('Fichier supprimé avec succès');
                location.reload();
            } else {
                alert(data.message || 'Erreur lors de la suppression');
            }
            
        } catch (error) {
            console.error('Delete File Error:', error);
            alert('Erreur lors de la suppression');
        }
    }

    async function deleteFolder(folderId) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer ce dossier ? Tous les fichiers seront supprimés.')) return;
        
        try {
            const data = await apiRequest(`/delete-folder/${folderId}`, 'DELETE');
            
            if (data.success) {
                alert('Dossier supprimé avec succès');
                location.reload();
            } else {
                alert(data.message || 'Erreur lors de la suppression');
            }
            
        } catch (error) {
            console.error('Delete Folder Error:', error);
            alert('Erreur lors de la suppression');
        }
    }

    function downloadFolder(folderId) {
        window.location.href = APP_URL + `/student/download-folder/${folderId}`;
    }

    // ============================================
    // DRAG & DROP
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        const fileItems = document.querySelectorAll('[data-file-id]');
        const dropZones = document.querySelectorAll('[data-folder-id]');
        
        console.log('Drag & Drop initialisé:', {
            fichiers: fileItems.length,
            zones: dropZones.length
        });

        fileItems.forEach(item => {
            item.addEventListener('dragstart', function(e) {
                e.dataTransfer.setData('text/plain', this.dataset.fileId);
                this.classList.add('dragging');
            });

            item.addEventListener('dragend', function() {
                this.classList.remove('dragging');
            });
        });

        dropZones.forEach(zone => {
            zone.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('drag-over');
            });

            zone.addEventListener('dragleave', function() {
                this.classList.remove('drag-over');
            });

            zone.addEventListener('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.classList.remove('drag-over');
                
                const fileId = e.dataTransfer.getData('text/plain');
                const folderId = this.dataset.folderId;
                
                if (fileId && folderId) {
                    moveFile(fileId, folderId);
                }
            });
        });
    });
</script>
</body>
</html>