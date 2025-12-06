<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinkModel extends Model
{
    use HasFactory;

    protected $table = 'link';
    protected $guarded = [];


        public function folder()
    {
        return $this->belongsTo(FolderModel::class, 'folder_id', 'id');
    }

    public function users()
    {
        return $this->hasOne(User::class, 'user_id', 'id');
    }


}
