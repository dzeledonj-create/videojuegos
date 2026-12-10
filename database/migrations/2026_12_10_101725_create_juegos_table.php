<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('juegos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('plataforma');
            $table->string('genero');
            $table->decimal('precio', 10, 2);
            $table->decimal('nota_media', 3, 1);
            $table->timestamps();
        });

        DB::table('juegos')->insert([
            [
                'titulo' => 'The Legends of Zeleda: Oscarina of time', 'plataforma' => 'Nintendo 64, Switch, Switch 2', 
                'genero' => 'Accion-Aventura', 'precio' => 39.99, 'nota_media' => '9.9',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'titulo' => 'Grand Theft Auto VI', 'plataforma' => 'PS5, Xbox Series X,S', 
                'genero' => 'Accion-Aventura, Mundo Abierto', 'precio' => 99.99, 'nota_media' => '9.9',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'titulo' => 'SoulCalibur', 'plataforma' => 'Dreamcast, Arcade', 
                'genero' => 'Lucha 3D', 'precio' => 35, 'nota_media' => '9.8',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'titulo' => 'Super Mario Galaxy 2', 'plataforma' => 'Nintendo Wii', 
                'genero' => 'Plataformas 3D', 'precio' => 69.99, 'nota_media' => '9.8',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'titulo' => 'Tony Hawks Pro Skater 2', 'plataforma' => 'PS1, PC, N64, Dreamcast', 
                'genero' => 'Deportes (Skate)', 'precio' => 15, 'nota_media' => '9.8',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'titulo' => 'Red Dead Redemption 2', 'plataforma' => 'PC, PS4, Xbox One', 
                'genero' => 'Accion-Aventura, Mundo Abierto', 'precio' => 69.99, 'nota_media' => '9.7',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('juegos');
    }
};
