<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class shared_files extends Model
{
    use HasFactory;

    protected $fillable = [
        'files_id',
        'user_id',
        'name',
        'path',
        'size',
        'type',
        'share_link',
        'subfolder_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function files()
    {
        return $this->belongsTo(Files::class);
    }

}
