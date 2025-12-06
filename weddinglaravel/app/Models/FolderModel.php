<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FolderModel extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'folder';
    protected $guarded = [];



    public function users()
    {
        return $this->hasOne(User::class, 'user_id', 'id');
    }


    public function photos()
    {
        return $this->hasMany(PhotoModel::class, 'folder_id', 'id');
    }
}
