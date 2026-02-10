<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Espace Élève - CloudStorage</title>
    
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
        
        .hero-section {
            background: rgba(0, 31, 63, 0.9);
            border-radius: 20px;
            border: 2px solid var(--bs-primary);
            backdrop-filter: blur(10px);
        }
        
        .section-card {
            background: rgba(33, 37, 41, 0.9);
            border-radius: 20px;
            border: 2px solid rgba(255, 215, 0, 0.2);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .section-card:hover {
            border-color: var(--bs-primary);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.2);
        }
        
        .folder-card, .file-card {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .folder-card:hover, .file-card:hover {
            background: rgba(255, 215, 0, 0.1);
            border-color: var(--bs-primary);
            transform: translateY(-3px);
        }
        
        .breadcrumb {
            background: rgba(33, 37, 41, 0.9);
            border-radius: 15px;
            border: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        .breadcrumb-item a {
            color: var(--bs-primary);
            text-decoration: none;
        }
        
        .badge-gold {
            background: var(--gradient-gold);
            color: var(--bs-secondary);
            font-weight: 700;
        }
        
        .empty-state {
            opacity: 0.6;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--gradient-gold);
            border-radius: 10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-section {
                padding: 1.5rem !important;
            }
            
            .section-card {
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="{{ route('student.index') }}">
                <i class="bi bi-cloud-arrow-up-fill text-gold me-2"></i>
                <span class="text-gold">CloudStorage</span>
            </a>
            
            <div class="d-flex align-items-center">
                <span class="badge badge-gold bg-gradient-gold px-3 py-2 me-3">
                    <i class="bi bi-person-circle me-2"></i>Élève
                </span>
                <a href="{{ route('admin.login') }}" class="btn btn-outline-warning">
                    <i class="bi bi-shield-lock me-2"></i>Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid px-4 py-4">
        <!-- Hero Section -->
        <div class="hero-section p-4 mb-4">
            <div class="text-center">
                <h1 class="display-5 fw-bold text-gold mb-3">
                    <i class="bi bi-mortarboard-fill me-2"></i>Espace Élève
                </h1>
                <p class="lead text-light mb-4">
                    Accédez aux ressources pédagogiques partagées par vos enseignants
                </p>
                
                <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
                    <span class="badge badge-gold bg-gradient-gold px-4 py-2">
                        <i class="bi bi-eye-fill me-2"></i>Lecture seule
                    </span>
                    
                    <!-- Search Bar -->
                    <div class="input-group" style="max-width: 400px;">
                        <span class="input-group-text bg-dark text-gold border-gold">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control bg-dark text-light border-gold" 
                               placeholder="Rechercher un fichier ou dossier...">
                    </div>
                </div>
            </div>
        </div>

        <!-- Breadcrumb -->
        @if(isset($currentFolder))
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb px-3 py-2">
                <li class="breadcrumb-item">
                    <a href="{{ route('student.index') }}" class="text-decoration-none">
                        <i class="bi bi-house-fill me-1"></i>Accueil
                    </a>
                </li>
                <li class="breadcrumb-item active text-light">
                    <i class="bi bi-folder-fill text-gold me-1"></i>{{ $currentFolder->name }}
                </li>
            </ol>
        </nav>
        @endif

        <!-- Stats -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="section-card p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-gradient-gold p-3 rounded-circle me-3">
                            <i class="bi bi-folder-fill fs-3 text-secondary"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 text-light">Dossiers</h5>
                            <h2 class="mb-0 text-gold fw-bold">{{ $folders->count() ?? 0 }}</h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="section-card p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-gradient-primary p-3 rounded-circle me-3">
                            <i class="bi bi-file-earmark-fill fs-3 text-light"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 text-light">Fichiers</h5>
                            <h2 class="mb-0 text-gold fw-bold">{{ $files->count() ?? 0 }}</h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="section-card p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-gradient-blue p-3 rounded-circle me-3">
                            <i class="bi bi-collection-fill fs-3 text-light"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 text-light">Contenu total</h5>
                            <h2 class="mb-0 text-gold fw-bold">{{ ($folders->count() ?? 0) + ($files->count() ?? 0) }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row g-4">
            <!-- Folders Section -->
            @if(isset($folders) && $folders->count() > 0)
            <div class="col-lg-6">
                <div class="section-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="text-gold mb-0">
                            <i class="bi bi-folder-fill me-2"></i>Dossiers
                        </h3>
                        <span class="badge badge-gold bg-gradient-gold px-3 py-2">
                            {{ $folders->count() }}
                        </span>
                    </div>
                    
                    <div class="row g-3" id="foldersList">
                        @foreach($folders as $folder)
                        <div class="col-sm-6 col-md-4 col-lg-6 col-xl-4">
                            <div class="folder-card rounded-3 p-3" 
                                 onclick="window.location.href='{{ route('student.folders.show', $folder->id) }}'"
                                 data-name="{{ strtolower($folder->name) }}">
                                <div class="text-center">
                                    <i class="bi bi-folder-fill fs-1 text-gold mb-2"></i>
                                    <h6 class="text-light mb-1">{{ $folder->name }}</h6>
                                    <small class="text-muted">
                                        {{ $folder->created_at->format('d/m/Y') }}
                                    </small>
                                    <div class="mt-2">
                                        <a href="{{ route('student.download.folder', $folder->id) }}" 
                                           class="btn btn-sm btn-outline-warning" 
                                           onclick="event.stopPropagation()">
                                            <i class="bi bi-download me-1"></i>Télécharger
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Files Section -->
            @if(isset($files) && $files->count() > 0)
            <div class="col-lg-6">
                <div class="section-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="text-gold mb-0">
                            <i class="bi bi-file-earmark-fill me-2"></i>Fichiers
                        </h3>
                        <span class="badge badge-gold bg-gradient-gold px-3 py-2">
                            {{ $files->count() }}
                        </span>
                    </div>
                    
                    <div class="files-list" id="filesList" style="max-height: 500px; overflow-y: auto;">
                        @foreach($files as $file)
                        @php
                            $extension = pathinfo($file->name, PATHINFO_EXTENSION);
                            $iconClass = 'file-earmark-text';
                            
                            if (in_array($extension, ['pdf'])) { $iconClass = 'file-earmark-pdf'; }
                            elseif (in_array($extension, ['doc', 'docx'])) { $iconClass = 'file-earmark-word'; }
                            elseif (in_array($extension, ['xls', 'xlsx'])) { $iconClass = 'file-earmark-excel'; }
                            elseif (in_array($extension, ['ppt', 'pptx'])) { $iconClass = 'file-earmark-ppt'; }
                            elseif (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) { $iconClass = 'file-earmark-image'; }
                        @endphp
                        <div class="file-card rounded-3 p-3 mb-3" data-name="{{ strtolower($file->name) }}">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-{{ $iconClass }}-fill fs-2 text-gold me-3"></i>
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
                                    <a href="{{ route('student.view', $file->id) }}" target="_blank" 
                                       class="btn btn-sm btn-outline-warning" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('student.download', $file->id) }}" 
                                       class="btn btn-sm btn-outline-success" title="Télécharger">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @elseif(!isset($folders) || $folders->count() == 0)
            <div class="col-12">
                <div class="section-card p-5 text-center empty-state">
                    <i class="bi bi-inbox-fill fs-1 text-gold mb-3"></i>
                    <h4 class="text-light mb-2">Aucun contenu disponible</h4>
                    <p class="text-muted">Les enseignants n'ont pas encore partagé de ressources.</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5 py-4 border-top border-gold">
        <div class="container-fluid px-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-light">
                        <i class="bi bi-cloud-arrow-up-fill text-gold me-2"></i>
                        CloudStorage - Espace Élève © 2024
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="text-muted">
                        Mode lecture seule - Accès aux ressources partagées
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            // Search in folders
            document.querySelectorAll('.folder-card').forEach(item => {
                const name = item.getAttribute('data-name');
                item.style.display = name.includes(searchTerm) ? 'block' : 'none';
            });
            
            // Search in files
            document.querySelectorAll('.file-card').forEach(item => {
                const name = item.getAttribute('data-name');
                item.style.display = name.includes(searchTerm) ? 'flex' : 'none';
            });
        });
        
        // Auto focus on search input
        document.addEventListener('keypress', function(e) {
            if (e.key === '/' && e.target.tagName !== 'INPUT') {
                e.preventDefault();
                document.getElementById('searchInput').focus();
            }
        });
    </script>
</body>
</html>