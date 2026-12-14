<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class juego extends Model
{
    //campos para rellenar
    protected $fillable = ['titulo', 'plataforma', 'genero', 'precio', 'nota_media'];
}
