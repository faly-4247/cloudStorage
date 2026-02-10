<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CloudStorage - Espace Étudiant</title>
    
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
        
        body {
            background: var(--gradient-blue);
            min-height: 100vh;
        }
        
        .navbar {
            background: rgba(0, 31, 63, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--bs-primary);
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
            border-radius: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .folder-card:hover, .file-item:hover {
            background: rgba(255, 215, 0, 0.1);
            border-color: var(--bs-primary);
            transform: translateY(-3px);
        }
        
        .btn-student {
            background: var(--gradient-gold);
            color: var(--bs-secondary);
            border: none;
            font-weight: bold;
        }
        
        .btn-student:hover {
            opacity: 0.9;
        }
        
        .student-header {
            background: rgba(0, 31, 63, 0.9);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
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
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="{{ route('student.index') }}">
                <i class="bi bi-cloud-arrow-up-fill text-gold me-2"></i>
                <span class="text-gold">CloudStorage</span>
                <small class="text-light ms-2">Espace Étudiant</small>
            </a>
            
            <div class="d-flex align-items-center">
                <a href="{{ route('admin.login') }}" class="btn btn-outline-warning">
                    <i class="bi bi-lock-fill me-2"></i>Accès Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid px-4 py-4">
        <!-- Header -->
        <div class="student-header">
            <h1 class="text-gold mb-3">
                <i class="bi bi-cloud-fill me-2"></i>Bibliothèque de Fichiers
            </h1>
            <p class="text-light mb-0">
                Accédez à tous les documents et ressources partagés par vos enseignants
            </p>
        </div>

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
                            <h2 class="mb-0 text-gold fw-bold">{{ $folders->count() }}</h2>
                        </div>
                    </div>
                    <p class="text-muted mb-0">Dossiers disponibles</p>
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
                            <h2 class="mb-0 text-gold fw-bold">{{ $files->count() }}</h2>
                        </div>
                    </div>
                    <p class="text-muted mb-0">Fichiers à la racine</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="section-card p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-gradient-blue p-3 rounded-circle me-3">
                            <i class="bi bi-download fs-3 text-light"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 text-light">Accès</h5>
                            <h2 class="mb-0 text-gold fw-bold">Gratuit</h2>
                        </div>
                    </div>
                    <p class="text-muted mb-0">Téléchargements illimités</p>
                </div>
            </div>
        </div>

        <!-- Folders Section -->
        <div class="section-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-gold mb-0">
                    <i class="bi bi-folder-fill me-2"></i>Dossiers
                </h3>
                <span class="badge bg-gradient-gold text-secondary px-3 py-2 fw-bold">
                    {{ $folders->count() }}
                </span>
            </div>
            
            @if($folders->count() > 0)
            <div class="row g-3">
                @foreach($folders as $folder)
                <div class="col-md-4 col-lg-3">
                    <div class="folder-card p-3 text-center" 
                         onclick="window.location.href='{{ route('student.folders.show', $folder->id) }}'">
                        <i class="bi bi-folder-fill fs-1 text-gold mb-2"></i>
                        <h6 class="text-light mb-1">{{ $folder->name }}</h6>
                        <small class="text-muted">
                            <i class="bi bi-files me-1"></i>
                            {{ $folder->files_count }} fichiers
                        </small>
                        <div class="mt-3">
                            <button class="btn btn-sm btn-outline-warning w-100">
                                <i class="bi bi-folder2-open me-1"></i>Ouvrir
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-folder-x fs-1 text-gold mb-3"></i>
                <p class="text-light mb-2">Aucun dossier disponible</p>
                <small class="text-muted">Les dossiers seront ajoutés par les administrateurs</small>
            </div>
            @endif
        </div>

        <!-- Files Section -->
        <div class="section-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-gold mb-0">
                    <i class="bi bi-file-earmark-fill me-2"></i>Fichiers à la Racine
                </h3>
                <span class="badge bg-gradient-gold text-secondary px-3 py-2 fw-bold">
                    {{ $files->count() }}
                </span>
            </div>
            
            @if($files->count() > 0)
            <div class="custom-scrollbar" style="max-height: 400px; overflow-y: auto;">
                @foreach($files as $file)
                <div class="file-item p-3 mb-3">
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
                            <a href="{{ route('student.view', $file->id) }}" class="btn btn-sm btn-outline-warning" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('student.download', $file->id) }}" class="btn btn-sm btn-outline-success" title="Télécharger">
                                <i class="bi bi-download"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-inbox-fill fs-1 text-gold mb-3"></i>
                <p class="text-light mb-0">Aucun fichier à la racine</p>
                <small class="text-muted">Les fichiers sont organisés dans des dossiers</small>
            </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="text-center mt-5 pt-4 border-top border-gold">
            <p class="text-muted">
                <i class="bi bi-shield-check me-1"></i>
                Plateforme sécurisée CloudStorage © {{ date('Y') }}
            </p>
            <small class="text-muted">
                Pour toute assistance, contactez l'administration
            </small>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>