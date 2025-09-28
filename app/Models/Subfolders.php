<?php

namespace App\Models;

use File;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subfolders extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'path',
        'user_id',
        'parent_id',
        'slug'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subfolders()
    {
        return $this->hasMany(Subfolders::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Subfolders::class, 'parent_id');
    }

    public function files()
    {
        return $this->hasMany(Files::class, 'subfolder_id');
    }

    public function shared_zip()
    {
        return $this->hasOne(shared_files::class, 'subfolder_id');
    }
}
