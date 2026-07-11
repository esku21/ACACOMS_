<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class News extends Model
{

    protected $fillable = [
        'created_by',
        'title',
        'description',
        'image_path',
        'video_source',
        'video_url'
    ];


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}