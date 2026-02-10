<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        
        body {
            background: var(--gradient-blue);
            min-height: 100vh;
        }
        
        .navbar {
            background: rgba(0, 31, 63, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--bs-primary);
        }
        
        .folder-header {
            background: rgba(33, 37, 41, 0.9);
            border-radius: 20px;
            border: 2px solid rgba(255, 215, 0, 0.3);
            backdrop-filter: blur(10px);
        }
        
        .file-card {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid transparent;
            border-radius: 15px;
            transition: all 0.3s ease;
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
                <small class="text-light ms-2">Étudiant</small>
            </a>
            
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('student.index') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Retour
                </a>
                
                <a href="{{ route('admin.login') }}" class="btn btn-outline-warning">
                    <i class="bi bi-lock-fill me-2"></i>Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid px-4 py-4">
        <!-- Folder Header -->
        <div class="folder-header p-4 mb-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-folder-fill fs-1 text-gold me-3"></i>
                <div>
                    <h1 class="text-light mb-1">{{ $folder->name }}</h1>
                    <p class="text-muted mb-0">
                        <i class="bi bi-files me-1"></i>
                        {{ $folder->files->count() }} fichiers
                        • 
                        <i class="bi bi-calendar me-1"></i>
                        Dossier créé le {{ $folder->created_at->format('d/m/Y') }}
                    </p>
                </div>
                
                <div class="ms-auto">
                    <button class="btn btn-warning" onclick="downloadFolder({{ $folder->id }})">
                        <i class="bi bi-download me-2"></i>Télécharger tout le dossier
                    </button>
                </div>
            </div>
        </div>

        <!-- Files List -->
        <div class="row">
            @if($folder->files->count() > 0)
                @foreach($folder->files as $file)
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="file-card p-3">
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
            @else
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-inbox-fill fs-1 text-gold mb-3"></i>
                    <h4 class="text-light mb-2">Ce dossier est vide</h4>
                    <p class="text-muted mb-0">Aucun fichier n'a été ajouté à ce dossier</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Back Button -->
        <div class="text-center mt-5">
            <a href="{{ route('student.index') }}" class="btn btn-lg btn-back px-5">
                <i class="bi bi-arrow-left me-2"></i>Retour à l'accueil
            </a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function downloadFolder(folderId) {
            if (!confirm('Télécharger tout le dossier ?')) return;
            window.location.href = `/student/download-folder/${folderId}`;
        }
        
        // Vérifier si le téléchargement a réussi
        @if(session('success'))
        alert('{{ session('success') }}');
        @endif
        
        @if(session('error'))
        alert('Erreur: {{ session('error') }}');
        @endif
    </script>
</body>
</html>