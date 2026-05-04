<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'content', 'is_pinned', 'password', 'image'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function labels()
    {
        return $this->belongsToMany(Label::class);
    }

    public function sharedWith() {
        return $this->belongsToMany(User::class, 'note_shares')
                    ->withPivot('mode')
                    ->withTimestamps();
    }
}
