<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dossier: {{ $currentFolder->name }} - CloudStorage</title>
    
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
        
        body {
            background: var(--gradient-blue);
            min-height: 100vh;
        }
        
        .navbar {
            background: rgba(0, 31, 63, 0.95) !important;
            border-bottom: 2px solid var(--bs-primary);
        }
        
        .breadcrumb {
            background: rgba(33, 37, 41, 0.9);
            border-radius: 15px;
            border: 1px solid rgba(255, 215, 0, 0.2);
            padding: 1rem;
        }
        
        .section-card {
            background: rgba(33, 37, 41, 0.9);
            border-radius: 20px;
            border: 2px solid rgba(255, 215, 0, 0.2);
            padding: 2rem;
            margin-bottom: 2rem;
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
        
        .text-gold {
            color: #FFD700 !important;
        }
        
        .border-gold {
            border-color: #FFD700 !important;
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
            </a>
            
            <div class="d-flex align-items-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning">
                        <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" class="text-gold text-decoration-none">
                        <i class="bi bi-house-fill me-1"></i>Dashboard
                    </a>
                </li>
                @if(isset($parentFolder) && $parentFolder)
                <li class="breadcrumb-item">
                    <a href="{{ route('folders.show', $parentFolder->id) }}" class="text-gold text-decoration-none">
                        {{ $parentFolder->name }}
                    </a>
                </li>
                @endif
                <li class="breadcrumb-item active text-light">
                    <i class="bi bi-folder-fill text-gold me-1"></i>{{ $currentFolder->name }}
                </li>
            </ol>
        </nav>

        <!-- Bouton retour -->
        <div class="mb-4">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-warning">
                <i class="bi bi-arrow-left me-2"></i>Retour au Dashboard
            </a>
            <button class="btn btn-warning ms-2" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-cloud-upload-fill me-2"></i>Upload dans ce dossier
            </button>
        </div>

        <!-- Sous-dossiers -->
        @if($folders->count() > 0)
        <div class="section-card">
            <h3 class="text-gold mb-4">
                <i class="bi bi-folder-fill me-2"></i>Sous-dossiers ({{ $folders->count() }})
            </h3>
            <div class="row g-3">
                @foreach($folders as $folder)
                <div class="col-md-3">
                    <div class="folder-card rounded-3 p-3" 
                         onclick="window.location.href='{{ route('folders.show', $folder->id) }}'">
                        <div class="text-center">
                            <i class="bi bi-folder-fill fs-1 text-gold mb-2"></i>
                            <h6 class="text-light mb-1">{{ $folder->name }}</h6>
                            <small class="text-muted">
                                {{ $folder->created_at->format('d/m/Y') }}
                            </small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Fichiers -->
        <div class="section-card">
            <h3 class="text-gold mb-4">
                <i class="bi bi-file-earmark-fill me-2"></i>Fichiers ({{ $files->count() }})
            </h3>
            
            @if($files->count() > 0)
            <div class="files-list">
                @foreach($files as $file)
                <div class="file-item rounded-3 p-3 mb-3" data-file-id="{{ $file->id }}">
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
                                        {{ number_format($file->file_size / 1024, 2) }} KB
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('view', $file->id) }}" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('download', $file->id) }}" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-download"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteFile({{ $file->id }})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-inbox-fill fs-1 text-gold mb-3"></i>
                <p class="text-light">Aucun fichier dans ce dossier</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Modal Upload -->
    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-cloud-upload-fill me-2"></i>Upload dans "{{ $currentFolder->name }}"
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="folder_id" value="{{ $currentFolder->id }}">
                        <div class="mb-4">
                            <label class="form-label">Sélectionner les fichiers</label>
                            <input type="file" name="files[]" class="form-control" multiple required>
                        </div>
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="bi bi-upload me-2"></i>Uploader
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        async function deleteFile(fileId) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer ce fichier ?')) return;
            
            try {
                const response = await fetch(`/api/delete-file/${fileId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Fichier supprimé avec succès');
                    location.reload();
                } else {
                    alert(data.message || 'Erreur lors de la suppression');
                }
                
            } catch (error) {
                console.error('Erreur:', error);
                alert('Erreur de connexion au serveur');
            }
        }
    </script>
</body>
</html>