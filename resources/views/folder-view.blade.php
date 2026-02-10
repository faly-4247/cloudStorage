<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dossier: {{ $folder->name }} - CloudStorage</title>
    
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
        
        .folder-card {
            background: rgba(33, 37, 41, 0.9);
            border-radius: 15px;
            border: 2px solid rgba(255, 215, 0, 0.3);
            backdrop-filter: blur(10px);
        }
        
        .file-card {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid transparent;
            border-radius: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
            height: 100%;
        }
        
        .file-card:hover {
            background: rgba(255, 215, 0, 0.1);
            border-color: var(--bs-primary);
            transform: translateY(-3px);
        }
        
        .btn-back {
            background: var(--gradient-gold);
            color: var(--bs-secondary);
            border: none;
            font-weight: bold;
        }
        
        .btn-back:hover {
            opacity: 0.9;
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
        
        /* Responsive */
        @media (max-width: 768px) {
            .file-card {
                margin-bottom: 1rem;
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
            
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('dashboard') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Retour au Dashboard
                </a>
                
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
        <!-- Dossier Header -->
        <div class="folder-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="bi bi-folder-fill fs-1 text-gold me-3"></i>
                    <div>
                        <h1 class="text-light mb-1">{{ $folder->name }}</h1>
                        <p class="text-muted mb-0">
                            <i class="bi bi-files me-1"></i>
                            {{ $filesInFolder->count() }} fichiers
                            • 
                            <i class="bi bi-calendar me-1"></i>
                            Créé le {{ $folder->created_at->format('d/m/Y') }}
                        </p>
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#uploadModal">
                        <i class="bi bi-cloud-upload-fill me-2"></i>Ajouter des fichiers
                    </button>
                    <button class="btn btn-success" onclick="downloadFolder({{ $folder->id }})">
                        <i class="bi bi-download me-2"></i>Télécharger le dossier
                    </button>
                </div>
            </div>
        </div>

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

        <!-- Liste des fichiers -->
        @if($filesInFolder->count() > 0)
        <div class="row">
            @foreach($filesInFolder as $file)
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="file-card p-3" draggable="true" data-file-id="{{ $file->id }}">
                    <div class="d-flex align-items-start mb-2">
                        <i class="bi bi-file-earmark-fill fs-2 text-gold me-3"></i>
                        <div class="flex-grow-1">
                            <h6 class="text-light mb-1" style="word-break: break-word;">{{ $file->name }}</h6>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">{{ number_format($file->size / 1024, 2) }} KB</small>
                                <small class="text-muted">{{ $file->created_at->format('d/m/Y') }}</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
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
            @endforeach
        </div>
        @else
        <!-- Message si dossier vide -->
        <div class="text-center py-5">
            <i class="bi bi-inbox-fill fs-1 text-gold mb-3"></i>
            <h4 class="text-light mb-2">Ce dossier est vide</h4>
            <p class="text-muted mb-4">Ajoutez des fichiers en cliquant sur le bouton "Ajouter des fichiers"</p>
            <button class="btn btn-warning btn-lg" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-cloud-upload-fill me-2"></i>Ajouter des fichiers
            </button>
        </div>
        @endif

        <!-- Section pour déplacer vers d'autres dossiers -->
        @if($folders->count() > 0)
        <div class="mt-5">
            <h4 class="text-gold mb-3">
                <i class="bi bi-arrow-left-right me-2"></i>Déplacer vers un autre dossier
            </h4>
            <div class="row">
                @foreach($folders as $otherFolder)
                <div class="col-md-4 col-lg-3 mb-3">
                    <div class="drop-zone folder-card p-3 text-center" 
                         data-folder-id="{{ $otherFolder->id }}"
                         style="cursor: pointer;">
                        <i class="bi bi-folder-fill fs-2 text-gold mb-2"></i>
                        <h6 class="text-light mb-1">{{ $otherFolder->name }}</h6>
                        <small class="text-muted">
                            {{ $otherFolder->files->count() }} fichiers
                        </small>
                        <div class="mt-2">
                            <small class="text-warning">
                                <i class="bi bi-arrow-down me-1"></i>
                                Déposer les fichiers ici
                            </small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-cloud-upload-fill me-2"></i>Ajouter des fichiers
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="folder_id" value="{{ $folder->id }}">
                        
                        <div class="mb-4">
                            <label class="form-label text-gold fw-bold">Sélectionner les fichiers</label>
                            <input type="file" name="files[]" class="form-control" multiple required 
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.gif,.zip,.rar,.mp3,.mp4,.avi,.mov,.txt,.php,.js,.html,.css">
                            <div class="form-text text-muted">
                                Formats acceptés : PDF, Word, Excel, PowerPoint, Images, Archives, Audio, Vidéo, Code
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-warning w-100 fw-bold py-2">
                            <i class="bi bi-upload me-2"></i>Uploader dans ce dossier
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
    console.log('App URL:', APP_URL);

    // ============================================
    // FONCTION AJAX UNIFIÉE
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
            
            console.log(`API ${method} ${url}`, data || '');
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
            alert('Erreur lors du déplacement. Vérifiez la console (F12).');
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
            alert('Erreur lors de la suppression. Vérifiez la console (F12).');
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
            alert('Erreur lors de la suppression. Vérifiez la console (F12).');
        }
    }

    function downloadFolder(folderId) {
        if (!confirm('Télécharger tout le dossier ?')) return;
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

        // Fichiers draggables
        fileItems.forEach(item => {
            item.addEventListener('dragstart', function(e) {
                e.dataTransfer.setData('text/plain', this.dataset.fileId);
                this.classList.add('dragging');
            });

            item.addEventListener('dragend', function() {
                this.classList.remove('dragging');
            });
        });

        // Zones de drop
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
        
        // Test automatique des routes
        testApiRoutes();
    });

    // ============================================
    // TEST AUTOMATIQUE DES API
    // ============================================
    async function testApiRoutes() {
        console.log('=== TEST AUTOMATIQUE DES API ===');
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        try {
            // Test 1: Route POST
            const postTest = await fetch(APP_URL + '/test-api/post', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ test: 'ok' })
            });
            console.log('POST Test:', postTest.status, postTest.ok ? '✓' : '✗');
            
            // Test 2: Route DELETE
            const deleteTest = await fetch(APP_URL + '/test-api/delete', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });
            console.log('DELETE Test:', deleteTest.status, deleteTest.ok ? '✓' : '✗');
            
            // Test 3: Route GET
            const getTest = await fetch(APP_URL + '/debug-app-url');
            console.log('GET Test:', getTest.status, getTest.ok ? '✓' : '✗');
            
            if (postTest.ok && deleteTest.ok && getTest.ok) {
                console.log('✓ Toutes les routes API fonctionnent correctement');
            } else {
                console.warn('⚠ Certaines routes API ont des problèmes');
            }
            
        } catch (error) {
            console.error('❌ Test API échoué:', error);
        }
    }
</script>
</body>
</html>