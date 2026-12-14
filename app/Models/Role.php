<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    // Campos que se pueden llenar de forma masiva (protege contra Mass Assignment)
    protected $fillable = ['nombre', 'descripcion'];

    // Un rol tiene muchos usuarios
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
