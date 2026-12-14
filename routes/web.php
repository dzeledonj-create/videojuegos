<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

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