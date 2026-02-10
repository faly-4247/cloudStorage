<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;
use App\Models\Folder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ApiController extends Controller
{
    public function moveFile(Request $request, $id)
    {
        try {
            $request->validate([
                'folder_id' => 'nullable|exists:folders,id',
            ]);
            
            $file = File::findOrFail($id);
            $oldFolder = $file->folder_id;
            
            $file->folder_id = $request->folder_id ?: null;
            $file->save();
            
            Log::info('File moved', [
                'file_id' => $id,
                'from_folder' => $oldFolder,
                'to_folder' => $file->folder_id
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Fichier déplacé avec succès',
                'data' => [
                    'file_id' => $file->id,
                    'file_name' => $file->name,
                    'new_folder_id' => $file->folder_id
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('moveFile error', [
                'error' => $e->getMessage(),
                'file_id' => $id,
                'request' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteFile($id)
    {
        try {
            $file = File::findOrFail($id);
            
            // Supprimer le fichier physique
            if (Storage::disk('public')->exists($file->path)) {
                Storage::disk('public')->delete($file->path);
                Log::info('Physical file deleted', ['path' => $file->path]);
            }
            
            $fileName = $file->name;
            $file->delete();
            
            Log::info('File deleted from database', ['file_id' => $id]);
            
            return response()->json([
                'success' => true,
                'message' => 'Fichier "' . $fileName . '" supprimé avec succès'
            ]);
            
        } catch (\Exception $e) {
            Log::error('deleteFile error', [
                'error' => $e->getMessage(),
                'file_id' => $id
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteFolder($id)
    {
        try {
            $folder = Folder::with('files')->findOrFail($id);
            
            $folderName = $folder->name;
            $fileCount = $folder->files->count();
            
            // Supprimer tous les fichiers du dossier
            foreach ($folder->files as $file) {
                if (Storage::disk('public')->exists($file->path)) {
                    Storage::disk('public')->delete($file->path);
                }
                $file->delete();
            }
            
            // Supprimer le dossier
            $folder->delete();
            
            Log::info('Folder deleted', [
                'folder_id' => $id,
                'folder_name' => $folderName,
                'files_deleted' => $fileCount
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Dossier "' . $folderName . '" et ses ' . $fileCount . ' fichiers supprimés avec succès'
            ]);
            
        } catch (\Exception $e) {
            Log::error('deleteFolder error', [
                'error' => $e->getMessage(),
                'folder_id' => $id
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
}