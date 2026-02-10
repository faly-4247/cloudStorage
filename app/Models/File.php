<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    protected $fillable = [
        'name',
        'path', 
        'size',
        'type',       // AJOUTEZ
        'mime_type',  // AJOUTEZ
        'folder_id',
        'user_id'
    ];
    
    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}