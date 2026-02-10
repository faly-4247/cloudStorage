<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Upload de fichiers</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .upload-form {
            border: 2px dashed #ccc;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }
        input[type="file"] {
            margin: 20px 0;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <h1>Upload de fichiers</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="upload-form">
        <form action="{{ route('file.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <h3>Sélectionnez vos fichiers</h3>
            <input type="file" name="files[]" multiple accept="*/*" required>
            <br>
            <button type="submit">📤 Uploader les fichiers</button>
        </form>
    </div>

    <hr style="margin: 40px 0;">

    <h2>Fichiers uploadés</h2>
    <div id="files-list">
        <!-- Les fichiers seront affichés ici -->
    </div>

    <script>
        // Charger la liste des fichiers
        fetch('/files')
            .then(response => response.json())
            .then(files => {
                const filesList = document.getElementById('files-list');
                if (files.length === 0) {
                    filesList.innerHTML = '<p>Aucun fichier uploadé.</p>';
                } else {
                    filesList.innerHTML = '<ul>' + files.map(file => `
                        <li>
                            📄 ${file.name} 
                            (${(file.file_size / 1024).toFixed(2)} KB)
                            - ${new Date(file.created_at).toLocaleString()}
                            <button onclick="deleteFile(${file.id})">🗑️ Supprimer</button>
                        </li>
                    `).join('') + '</ul>';
                }
            });

        function deleteFile(id) {
            if (confirm('Voulez-vous vraiment supprimer ce fichier ?')) {
                fetch(`/files/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Fichier supprimé avec succès');
                        location.reload();
                    }
                });
            }
        }
    </script>
</body>
</html>