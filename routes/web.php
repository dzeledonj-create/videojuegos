<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\juego;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/nivel1/juegos', function() {
    $juegos = DB::select('SELECT * FROM juegos');
    return response()->json($juegos);
});
Route::get('/nivel1/juegos/{id}', function($id) {
    $juegos = DB::select('SELECT * FROM juegos WHERE id = ?',[$id]);
    if (!$juegos){
        return response()->json(['mensaje' => 'No existe ningun registro con este id'], 404);
    }else{
    return response()->json($juegos);
}})->whereNumber('id');
Route::get('/nivel1/juegos/filtro/{titulo}', function($titulo) {
    $juegos = DB::select('SELECT * FROM juegos WHERE LIKE ?', ['%$titulo%']);
    return response()->json($juegos);
});
Route::get('/nivel1/juegos/baratos/{precio}', function($precio){
    $juegos = DB::select('SELECT * FROM juegos WHERE precio <= ? ORDER BY precio ASC', [$precio]);
    return response()->json($juegos);
});
Route::get('/nivel1/juegos/stats', function(){
    $juegos = DB::selectOne('SELECT COUNT(*) AS total, AVG(nota_media) AS media, MAX(precio) AS mas_caro, MIN(precio) AS mas_barato FROM juegos');
    return response()->json([
        'total' => $juegos->total,
        'nota_media' => round($juegos->media, 2),
        'mas_caro' => round($juegos->mas_caro, 2),
        'mas_barato' =>round($juegos->mas_barato, 2)
    ]);
});
Route::get('nivel1/juegos/insertar', function(){
    DB::insert('INSERT INTO juegos (titulo, plataforma, genero, precio, nota_media, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())', ['Elden Ring', 'PC, PS4, PS5, Xbox one, switch', 'RPG de Accion, mundo abierto', 59, 9]);
    return response()->json(['mensaje' => 'Producto insertado correctamente']);
});
Route::get('nivel1/juegos/Update/{precio}/{id}', function($precio, $id){
    $juegos = DB::update('UPDATE juegos SET precio = ?, updated_at = NOW() WHERE id = ?', [$precio, $id,]);
    if ($juegos === 0){
        return response()->json(['mensaje' => 'no existe ningun juego con este id'], 404);
    }
    return response()->json(['mensaje' => 'producto actualizado correctamente']);
});
Route::get('nivel1/juegos/eliminar/{id}', function($id){
    $juegos = DB::delete('DELETE FROM juegos WHERE id = ?', [$id]);
    if ($juegos === 0){
        return response()->json(['mensaje' => 'no existe ningun juego con este id'], 404);
    }
    return response()->json(['mensaje' => 'producto eliminado correctamente']);
});

// nievl 2 querys sin inyeccione en sql

Route::get('/nivel2/juegos', function() {
    $juegos = DB::table('juegos')->get();
    return response()->json($juegos);
});
Route::get('/nivel2/juegos/{id}', function($id) {
    $juegos = DB::table('juegos')->where('id', $id)->first();
    if (!$juegos){
        return response()->json(['mensaje' => 'No existe ningun registro con este id'], 404);
    }else{
    return response()->json($juegos);
}})->whereNumber('id');
Route::get('/nivel2/juegos/filtro/{titulo}', function($titulo) {
    $juegos = DB::table('juegos')->where('titulo', 'LIKE', '%'.$titulo.'%')->get();
    if ($juegos->isEmpty()){
        return response()->json(['mensaje' => 'No existe ningun registro con este titulo'], 404);
    }else{
    return response()->json($juegos);
}});
Route::get('/nivel2/juegos/baratos/{precio}', function($precio){
    $juegos = DB::table('juegos')->where('precio', '<=', $precio)->orderBy('precio', 'asc')->get();
    if ($juegos->isEmpty()){
        return response()->json(['mensaje' => 'No existe ningun registro con este precio'], 404);
    }else{
    return response()->json($juegos);
}});
Route::get('/nivel2/stats', function () {
    return response()->json([
        'total' => DB::table('juegos')->count(),
        'nota_media' => round(DB::table('juegos')->avg('nota_media'), 2),
        'mas_caro' => DB::table('juegos')->max('precio'),
        'mas_barato' => DB::table('juegos')->min('precio'),
    ]);
});
Route::get('/nivel2/juegos/buscar/{genero}', function($genero) {
    $juegos = DB::table('juegos')->where('genero', 'LIKE', '%'.$genero.'%')->get();
    if ($juegos->isEmpty()){
        return response()->json(['mensaje' => 'No existe ningun registro con este genero'], 404);
    }else{
    return response()->json($juegos);
}});
Route::get('/nivel2/juegos/insertar', function(){
    DB::table('juegos')->insert([
        'titulo' => 'Elden Ring',
        'plataforma' => 'PC, PS4, PS5, Xbox one, switch',
        'genero' => 'RPG de Accion, mundo abierto',
        'precio' => 59,
        'nota_media' => 9,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    return response()->json(['mensaje' => 'Producto insertado correctamente']);
});
Route::get('/nivel2/juegos/Update/{precio}/{id}', function($precio, $id){
    $juegos = DB::table('juegos')->where('id', $id)->update(['precio' => $precio, 'updated_at' => now()]);
    if ($juegos === 0){
        return response()->json(['mensaje' => 'no existe ningun juego con este id'], 404);
    }else{
    return response()->json(['mensaje' => 'producto actualizado correctamente']);
}});
Route::get('/nivel2/juegos/eliminar/{id}', function($id){
    $juegos = DB::table('juegos')->where('id', $id)->delete();
    if ($juegos === 0){
        return response()->json(['mensaje' => 'no existe ningun juego con este id'], 404);
    }else{
    return response()->json(['mensaje' => 'producto eliminado correctamente']);
}});

// nivel 3 ahora con eloquent

Route::get('/nivel3/juegos', function() {
    $juegos = juego::all();
    return response()->json($juegos);
});
Route::get('/nivel3/juegos/{id}', function($id) {
    $juegos = juego::find($id);
    if (!$juegos){
        return response()->json(['mensaje' => 'No existe ningun registro con este id'], 404);
    }else{
    return response()->json($juegos);
}})->whereNumber('id');
Route::get('/nivel3/juegos/filtro/{titulo}', function($titulo) {
    $juegos = juego::where('titulo', 'LIKE', '%'.$titulo.'%')->get();
    if ($juegos->isEmpty()){
        return response()->json(['mensaje' => 'No existe ningun registro con este titulo'], 404);
    }else{
    return response()->json($juegos);
}});
Route::get('/nivel3/juegos/insertar', function(){
    $juego = juego::create([
        'titulo' => 'Albion Online',
        'plataforma' => 'PC, Movil',
        'genero' => 'RPG de Accion, mundo abierto',
        'precio' => 0,
        'nota_media' => 8
    ]);
    return response()->json(['mensaje' => 'Producto insertado correctamente']);
});
Route::get('/nivel3/juegos/actualizar/{id}', function($id){
    $juego = juego::find($id);
    if (!$juego){
        return response()->json(['mensaje' => 'No existe ningun registro con este id'], 404);
    }else{
        $juego->precio = 19.99;
        $juego->save();
        return response()->json(['mensaje' => 'Producto actualizado correctamente']);
    }
});
Route::get('/nivel3/juegos/eliminar/{id}', function($id){
    $juego = juego::find($id);
    if (!$juego){
        return response()->json(['mensaje' => 'No existe ningun registro con este id'], 404);
    }else{
        $juego->delete();
        return response()->json(['mensaje' => 'Producto eliminado correctamente']);
    }
});