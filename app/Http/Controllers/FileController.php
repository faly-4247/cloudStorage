<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;
use App\Models\Folder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class FileController extends Controller
{
    public function dashboard()
    {
        $files = File::whereNull('folder_id')->get();
        $folders = Folder::withCount('files')->get();
        
        return view('dashboard', compact('files', 'folders'));
    }

    public function upload(Request $request)
    {
        try {
            $request->validate([
                'files' => 'required',
                'files.*' => 'file|max:10240',
            ]);
            
            $folder_id = $request->folder_id ?: null;
            $uploadedFiles = [];
            
            foreach ($request->file('files') as $file) {
                $path = $file->store('uploads', 'public');
                
                // Préparer les données
                $fileData = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'folder_id' => $folder_id,
                    'user_id' => Auth::id(),
                ];
                
                // Ajouter type si la colonne existe
                if (Schema::hasColumn('files', 'type')) {
                    $fileData['type'] = $this->getFileType($file->getClientOriginalExtension());
                }
                
                // Ajouter mime_type si la colonne existe
                if (Schema::hasColumn('files', 'mime_type')) {
                    $fileData['mime_type'] = $file->getMimeType();
                }
                
                $uploadedFile = File::create($fileData);
                $uploadedFiles[] = $uploadedFile;
            }
            
            return back()->with('success', count($uploadedFiles) . ' fichier(s) uploadé(s) avec succès!');
            
        } catch (\Exception $e) {
            Log::error('Upload error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Erreur lors de l\'upload: ' . $e->getMessage());
        }
    }
    
    private function getFileType($extension)
    {
        $types = [
            'pdf' => 'document', 'doc' => 'document', 'docx' => 'document',
            'txt' => 'document', 'xls' => 'spreadsheet', 'xlsx' => 'spreadsheet',
            'ppt' => 'presentation', 'pptx' => 'presentation', 'jpg' => 'image',
            'jpeg' => 'image', 'png' => 'image', 'gif' => 'image', 'mp4' => 'video',
            'avi' => 'video', 'mov' => 'video', 'mp3' => 'audio', 'wav' => 'audio',
            'zip' => 'archive', 'rar' => 'archive', 'php' => 'code', 'js' => 'code',
            'html' => 'code', 'css' => 'code'
        ];
        
        return $types[strtolower($extension)] ?? 'other';
    }

    public function download($id)
    {
        try {
            $file = File::findOrFail($id);
            $path = storage_path('app/public/' . $file->path);
            
            if (!file_exists($path)) {
                return back()->with('error', 'Fichier introuvable');
            }
            
            return response()->download($path, $file->name);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    public function view($id)
    {
        try {
            $file = File::findOrFail($id);
            $path = storage_path('app/public/' . $file->path);
            
            if (!file_exists($path)) {
                return back()->with('error', 'Fichier introuvable');
            }
            
            return response()->file($path);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }
}