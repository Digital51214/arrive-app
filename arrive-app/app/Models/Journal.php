<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
protected $fillable = [
    'user_id', 'mood_rate', 'color_code', 'mood', 
    'title', 'tags', 'content', 'difficulties', 
    'images', 'category'
];
}