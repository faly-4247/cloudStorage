<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;
use App\Models\Folder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    public function index()
    {
        $files = File::whereNull('folder_id')->get();
        $folders = Folder::withCount('files')->get();
        
        return view('student-view', compact('files', 'folders'));
    }

    public function show($id)
    {
        $folder = Folder::with('files')->findOrFail($id);
        return view('student-folder', compact('folder'));
    }

    public function download($id)
    {
        try {
            $file = File::findOrFail($id);
            $path = storage_path('app/public/' . $file->path);
            
            if (!file_exists($path)) {
                Log::error('File not found on disk', ['file_id' => $id, 'path' => $file->path]);
                return back()->with('error', 'Fichier introuvable sur le serveur');
            }
            
            Log::info('File downloaded', ['file_id' => $id, 'file_name' => $file->name]);
            return response()->download($path, $file->name);
            
        } catch (\Exception $e) {
            Log::error('Download error', ['file_id' => $id, 'error' => $e->getMessage()]);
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

    public function downloadFolder($id)
    {
        try {
            $folder = Folder::with('files')->findOrFail($id);
            
            if ($folder->files->isEmpty()) {
                return back()->with('error', 'Le dossier est vide');
            }
            
            // Vérifier si ZipArchive est disponible
            if (!class_exists('ZipArchive')) {
                Log::error('ZipArchive not available');
                return back()->with('error', 'Extension ZIP non disponible sur le serveur. Contactez l\'administrateur.');
            }
            
            $zip = new \ZipArchive;
            $cleanName = $this->cleanFileName($folder->name);
            $zipFileName = 'dossier-' . $cleanName . '-' . time() . '.zip';
            $zipPath = storage_path('app/public/temp/' . $zipFileName);
            
            // Créer le dossier temp s'il n'existe pas
            $tempDir = dirname($zipPath);
            if (!is_dir($tempDir)) {
                if (!mkdir($tempDir, 0755, true)) {
                    Log::error('Failed to create temp directory', ['path' => $tempDir]);
                    return back()->with('error', 'Impossible de créer le dossier temporaire');
                }
            }
            
            // Ouvrir l'archive ZIP
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== TRUE) {
                Log::error('Failed to open zip archive', ['path' => $zipPath]);
                return back()->with('error', 'Impossible de créer l\'archive ZIP');
            }
            
            // Ajouter les fichiers à l'archive
            $addedFiles = 0;
            foreach ($folder->files as $file) {
                $filePath = storage_path('app/public/' . $file->path);
                if (file_exists($filePath)) {
                    // Utiliser le nom du fichier uniquement, pas le chemin complet
                    $localName = $folder->name . '/' . $file->name;
                    if ($zip->addFile($filePath, $localName)) {
                        $addedFiles++;
                    } else {
                        Log::warning('Failed to add file to zip', ['file' => $filePath]);
                    }
                } else {
                    Log::warning('File not found for zip', ['file' => $filePath]);
                }
            }
            
            $zip->close();
            
            // Vérifier si au moins un fichier a été ajouté
            if ($addedFiles === 0) {
                unlink($zipPath); // Supprimer l'archive vide
                return back()->with('error', 'Aucun fichier valide trouvé pour le téléchargement');
            }
            
            // Vérifier que le fichier ZIP a été créé
            if (!file_exists($zipPath)) {
                return back()->with('error', 'L\'archive ZIP n\'a pas été créée');
            }
            
            // Vérifier la taille du fichier
            $fileSize = filesize($zipPath);
            if ($fileSize === 0) {
                unlink($zipPath);
                return back()->with('error', 'L\'archive ZIP est vide');
            }
            
            Log::info('Zip archive created', [
                'folder_id' => $id,
                'folder_name' => $folder->name,
                'zip_file' => $zipFileName,
                'size' => $fileSize,
                'files_added' => $addedFiles
            ]);
            
            // Télécharger le fichier
            return response()->download($zipPath, $zipFileName, [
                'Content-Type' => 'application/zip',
                'Content-Length' => $fileSize
            ])->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            Log::error('Erreur downloadFolder: ' . $e->getMessage(), [
                'folder_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);
            
            // Nettoyer le fichier temporaire en cas d'erreur
            if (isset($zipPath) && file_exists($zipPath)) {
                @unlink($zipPath);
            }
            
            return back()->with('error', 'Erreur lors du téléchargement: ' . $e->getMessage());
        }
    }
    
    // Fonction pour nettoyer les noms de fichiers
    private function cleanFileName($name)
    {
        if (empty($name)) {
            return 'dossier';
        }
        
        // Convertir les caractères spéciaux
        $name = iconv('UTF-8', 'ASCII//TRANSLIT', $name);
        // Remplace les caractères spéciaux par des tirets
        $clean = preg_replace('/[^a-zA-Z0-9_-]/', '-', $name);
        // Supprime les tirets multiples
        $clean = preg_replace('/-+/', '-', $clean);
        // Supprime les tirets au début et à la fin
        $clean = trim($clean, '-');
        // Convertir en minuscules
        $clean = strtolower($clean);
        // Limite la longueur
        $clean = substr($clean, 0, 50);
        
        return $clean ?: 'dossier';
    }
    
    // Fonction de test pour vérifier le téléchargement
    public function testDownload($id)
    {
        try {
            $folder = Folder::with('files')->findOrFail($id);
            
            $response = [
                'folder_id' => $folder->id,
                'folder_name' => $folder->name,
                'file_count' => $folder->files->count(),
                'zip_available' => class_exists('ZipArchive'),
                'clean_name' => $this->cleanFileName($folder->name),
                'files' => $folder->files->map(function($file) {
                    return [
                        'id' => $file->id,
                        'name' => $file->name,
                        'path' => $file->path,
                        'exists' => file_exists(storage_path('app/public/' . $file->path))
                    ];
                })
            ];
            
            return response()->json($response);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
}