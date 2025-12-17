<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageModel extends Model
{
    use HasFactory;
    protected $table = 'package';
    protected $guarded = [];

    protected $casts = [
        'feature' => 'array',
    ];
    // public function folderpackage()
    // {
    //     return $this->hasMany(FolderPackageModel::class, 'package_id', 'id');
    // }
}
