<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relação com Squad
    public function squad()
    {
        return $this->belongsTo(Squad::class);
    }

    // Relação com Usuários (Equipe)
    public function users()
    {
        return $this->belongsToMany(User::class, 'project_users');
    }

    // Relação com Backlog
    public function backlogs()
    {
        return $this->hasMany(Backlog::class);
    }

    // Relação com Changelog
    public function changelogs()
    {
        return $this->hasMany(Changelog::class);
    }
}