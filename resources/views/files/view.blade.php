<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualiser - {{ $file->original_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-eye text-blue-600"></i> {{ $file->original_name }}
                    </h1>
                    <p class="text-sm text-gray-600 mt-2">
                        Taille: {{ $file->formatted_size }} | 
                        Uploadé le: {{ $file->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('files.download', $file->id) }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        <i class="fas fa-download"></i> Télécharger
                    </a>
                    <a href="{{ route('files.index') }}" 
                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
        </div>

        <!-- Contenu -->
        <div class="bg-white rounded-lg shadow-md p-6">
            @php
                $extension = strtolower(pathinfo($file->original_name, PATHINFO_EXTENSION));
                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp'];
                $videoExtensions = ['mp4', 'webm', 'ogg', 'mov'];
                $audioExtensions = ['mp3', 'wav', 'ogg', 'flac'];
                $pdfExtensions = ['pdf'];
                $textExtensions = ['txt', 'md', 'log', 'csv', 'json', 'xml'];
            @endphp

            @if(in_array($extension, $imageExtensions))
                <!-- Image -->
                <div class="text-center">
                    <img src="{{ $url }}" alt="{{ $file->original_name }}" class="max-w-full h-auto mx-auto rounded-lg shadow-lg">
                </div>

            @elseif(in_array($extension, $videoExtensions))
                <!-- Vidéo -->
                <div class="text-center">
                    <video controls class="max-w-full h-auto mx-auto rounded-lg shadow-lg">
                        <source src="{{ $url }}" type="video/{{ $extension }}">
                        Votre navigateur ne supporte pas la lecture vidéo.
                    </video>
                </div>

            @elseif(in_array($extension, $audioExtensions))
                <!-- Audio -->
                <div class="text-center">
                    <i class="fas fa-music text-gray-300 text-6xl mb-4"></i>
                    <audio controls class="w-full max-w-md mx-auto">
                        <source src="{{ $url }}" type="audio/{{ $extension }}">
                        Votre navigateur ne supporte pas la lecture audio.
                    </audio>
                </div>

            @elseif(in_array($extension, $pdfExtensions))
                <!-- PDF -->
                <iframe src="{{ $url }}" class="w-full" style="height: 80vh;" frameborder="0"></iframe>

            @elseif(in_array($extension, $textExtensions))
                <!-- Fichier texte -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <pre class="text-sm overflow-x-auto">{{ $fileContent }}</pre>
                </div>

            @else
                <!-- Fichier non visualisable -->
                <div class="text-center py-12">
                    <i class="fas fa-file text-gray-300 text-6xl mb-4"></i>
                    <p class="text-gray-600 text-lg mb-4">Ce type de fichier ne peut pas être visualisé directement</p>
                    <p class="text-gray-500 mb-6">Extension: .{{ $extension }}</p>
                    <a href="{{ route('files.download', $file->id) }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg inline-block">
                        <i class="fas fa-download"></i> Télécharger le fichier
                    </a>
                </div>
            @endif
        </div>

        <!-- Informations -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fas fa-info-circle text-blue-600"></i> Informations du fichier
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Nom original:</p>
                    <p class="font-semibold">{{ $file->original_name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Taille:</p>
                    <p class="font-semibold">{{ $file->formatted_size }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Type MIME:</p>
                    <p class="font-semibold">{{ $file->mime_type }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Date d'upload:</p>
                    <p class="font-semibold">{{ $file->created_at->format('d/m/Y à H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>