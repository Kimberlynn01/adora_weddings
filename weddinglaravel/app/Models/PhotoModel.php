<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PhotoModel extends Model
{
    use HasFactory, SoftDeletes;


    protected $table = 'photo';
    protected $guarded = [];

    public function folder()
    {
        return $this->belongsTo(FolderModel::class, 'folder_id', 'id');
    }
}
