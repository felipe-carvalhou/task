<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Changelog extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relação com Projeto
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Relação com Autor (Usuario) - Importante para o painel funcionar
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relação com Backlog
    public function backlog()
    {
        return $this->belongsTo(Backlog::class);
    }
}