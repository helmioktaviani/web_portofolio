<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'project_title',
        'project_type',
        'client_name',
        'role',
        'start_date',
        'end_date',
        'is_ongoing',
        'description',
        'technologies',
        'project_url',
        'github_url',
        'thumbnail',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_ongoing' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}