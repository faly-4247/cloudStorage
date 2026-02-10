<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Folder;
use App\Models\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use ZipArchive;

class FolderController extends Controller
{
    public function createFolder(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
            ]);
            
            Folder::create([
                'name' => $request->name,
                'user_id' => Auth::id(),
            ]);
            
            return back()->with('success', 'Dossier créé avec succès!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $folder = Folder::with('files')->findOrFail($id);
        $folders = Folder::where('id', '!=', $id)->get(); // Tous les dossiers sauf celui en cours
        
        // Passez les fichiers du dossier à la vue
        return view('folder-view', [
            'folder' => $folder,
            'filesInFolder' => $folder->files, // Nom correct de la variable
            'folders' => $folders
        ]);
    }

    public function downloadFolder($id)
    {
        $folder = Folder::with('files')->findOrFail($id);
        
        if ($folder->files->isEmpty()) {
            return back()->with('error', 'Le dossier est vide');
        }
        
        $zip = new ZipArchive;
        $zipFileName = 'dossier-' . $folder->name . '-' . time() . '.zip';
        $zipPath = storage_path('app/public/temp/' . $zipFileName);
        
        if (!is_dir(dirname($zipPath))) {
            mkdir(dirname($zipPath), 0755, true);
        }
        
        if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
            foreach ($folder->files as $file) {
                $filePath = storage_path('app/public/' . $file->path);
                if (file_exists($filePath)) {
                    $zip->addFile($filePath, $folder->name . '/' . $file->name);
                }
            }
            $zip->close();
        } else {
            return back()->with('error', 'Impossible de créer l\'archive ZIP');
        }
        
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
}