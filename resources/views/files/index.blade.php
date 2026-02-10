<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestionnaire de Fichiers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <!-- En-tête -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-folder-open text-blue-600"></i> Gestionnaire de Fichiers
            </h1>
            <p class="text-gray-600">Uploadez, organisez et gérez vos fichiers facilement</p>
            
            <!-- Fil d'Ariane -->
            <div class="mt-4 text-sm text-gray-600">
                <i class="fas fa-map-marker-alt"></i> Dossier actuel: <strong class="text-blue-600">{{ $currentFolder }}</strong>
            </div>
        </div>

        <!-- Messages -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                <p class="font-bold">Succès !</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <p class="font-bold">Erreur !</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <p class="font-bold">Erreurs :</p>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Upload -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-cloud-upload-alt text-blue-600"></i> Upload de fichiers
                </h2>
                <form action="{{ route('files.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="folder" value="{{ $currentFolder }}">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Sélectionner les fichiers (Max 2GB par fichier)
                        </label>
                        <input 
                            type="file" 
                            name="files[]" 
                            multiple
                            class="w-full px-3 py-2 border border-gray-300 rounded-md"
                            required
                        >
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-upload"></i> Uploader les fichiers
                    </button>
                </form>
            </div>

            <!-- Créer dossier -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-folder-plus text-green-600"></i> Créer un dossier
                </h2>
                <form action="{{ route('files.folder.create') }}" method="POST">
                    @csrf
                    <input type="hidden" name="parent_folder" value="{{ $currentFolder }}">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Nom du dossier
                        </label>
                        <input 
                            type="text" 
                            name="folder_name" 
                            placeholder="mon_dossier"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md"
                            required
                        >
                        <p class="text-xs text-gray-500 mt-1">Lettres, chiffres, tirets et underscores uniquement</p>
                    </div>
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-plus"></i> Créer le dossier
                    </button>
                </form>
            </div>
        </div>

        <!-- Dossiers -->
        @if($folders->isNotEmpty())
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-folder text-yellow-600"></i> Dossiers ({{ $folders->count() }})
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($folders as $folder)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                        <div class="text-center">
                            <a href="{{ route('files.index', ['folder' => $folder['path']]) }}" class="block">
                                <i class="fas fa-folder text-yellow-500 text-4xl mb-2"></i>
                                <p class="text-sm font-medium text-gray-700 truncate">{{ $folder['name'] }}</p>
                            </a>
                            <form action="{{ route('files.folder.delete', $folder['name']) }}" method="POST" class="mt-2" onsubmit="return confirm('Supprimer ce dossier ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-xs">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Liste des fichiers -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-file text-gray-600"></i> Fichiers ({{ $filesFromDB->count() }})
            </h2>
            
            @if($filesFromDB->isEmpty())
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                    <p class="text-gray-500 text-lg">Aucun fichier pour le moment</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fichier</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Taille</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($filesFromDB as $file)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <i class="fas fa-file text-gray-400 mr-3"></i>
                                            <span class="text-sm font-medium text-gray-900">{{ $file->original_name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $file->formatted_size }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $file->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4 text-right text-sm">
                                        <!-- Visualiser -->
                                        <a href="{{ route('files.view', $file->id) }}" 
                                           class="text-purple-600 hover:text-purple-900 mr-2"
                                           title="Visualiser">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <!-- Télécharger -->
                                        <a href="{{ route('files.download', $file->id) }}" 
                                           class="text-blue-600 hover:text-blue-900 mr-2"
                                           title="Télécharger">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        
                                        <!-- Déplacer -->
                                        <button onclick="openMoveModal({{ $file->id }}, '{{ $file->original_name }}')"
                                                class="text-green-600 hover:text-green-900 mr-2"
                                                title="Déplacer">
                                            <i class="fas fa-arrows-alt"></i>
                                        </button>
                                        
                                        <!-- Supprimer -->
                                        <form action="{{ route('files.delete', $file->id) }}" 
                                              method="POST" 
                                              class="inline" 
                                              onsubmit="return confirm('Supprimer ce fichier ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Stockage -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-hdd text-purple-600"></i> Informations de stockage
            </h2>
            <div id="storage-info" class="text-gray-600">Chargement...</div>
        </div>
    </div>

    <!-- Modal Déplacer -->
    <div id="moveModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Déplacer le fichier</h3>
                <form id="moveForm" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Fichier:</label>
                        <p id="fileName" class="text-sm text-gray-600 mb-4"></p>
                        
                        <label class="block text-gray-700 text-sm font-bold mb-2">Destination:</label>
                        <select name="destination_folder" class="w-full px-3 py-2 border rounded-md" required>
                            <option value="uploads">Dossier principal</option>
                            @foreach($folders as $folder)
                                <option value="{{ $folder['path'] }}">{{ $folder['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeMoveModal()" 
                                class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                            Annuler
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Déplacer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Charger infos stockage
        fetch('{{ route('files.storage.info') }}')
            .then(response => response.json())
            .then(data => {
                document.getElementById('storage-info').innerHTML = `
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="text-center p-4 bg-blue-50 rounded">
                            <p class="text-sm text-gray-600">Espace total</p>
                            <p class="text-2xl font-bold text-blue-600">${data.total}</p>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded">
                            <p class="text-sm text-gray-600">Espace libre</p>
                            <p class="text-2xl font-bold text-green-600">${data.free}</p>
                        </div>
                        <div class="text-center p-4 bg-orange-50 rounded">
                            <p class="text-sm text-gray-600">Espace utilisé</p>
                            <p class="text-2xl font-bold text-orange-600">${data.used}</p>
                        </div>
                        <div class="text-center p-4 bg-purple-50 rounded">
                            <p class="text-sm text-gray-600">Pourcentage</p>
                            <p class="text-2xl font-bold text-purple-600">${data.percentage}%</p>
                        </div>
                    </div>
                `;
            })
            .catch(() => {
                document.getElementById('storage-info').innerHTML = '<p class="text-red-600">Erreur de chargement</p>';
            });

        // Modal déplacer
        function openMoveModal(fileId, fileName) {
            document.getElementById('fileName').textContent = fileName;
            document.getElementById('moveForm').action = `/files/move/${fileId}`;
            document.getElementById('moveModal').classList.remove('hidden');
        }

        function closeMoveModal() {
            document.getElementById('moveModal').classList.add('hidden');
        }
    </script>
</body>
</html>