<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatiPage extends Model
{
    protected $table = 'sati_pages';

    protected $fillable = ['page_title', 'noted_on', 'body_feel', 'mood_word', 'minutes', 'private', 'words'];

    protected $casts = ['noted_on' => 'date', 'private' => 'boolean'];
}
