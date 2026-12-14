# Videojuegos

Ejercicio de Laravel 12 con la tabla `juegos` (titulo, plataforma, genero, precio, nota_media), hecho de tres formas: SQL directo, Query Builder y Eloquent.

## Comparación de los 3 niveles

| Aspecto | Nivel 1 (SQL directo) | Nivel 2 (Query Builder) | Nivel 3 (Eloquent) |
|---|---|---|---|
| ¿Cuántas líneas necesitas para listar todos? | 2 líneas dentro de la ruta, pero la de la consulta es la más larga porque llevo el SQL entero: `DB::select('SELECT * FROM juegos')` | 2 líneas, y la consulta es más corta: `DB::table('juegos')->get()` | 2 líneas, y es la más corta de todas: `Juego::all()`. Ni siquiera escribo el nombre de la tabla |
| ¿Necesitas escribir SQL? | Sí, todo: SELECT, WHERE, ORDER BY, INSERT, UPDATE y DELETE, con los `?` y el array de valores aparte | No. Uso métodos como `where`, `orderBy`, `count` o `insert` y Laravel genera el SQL | No. Trabajo con el modelo `Juego` y sus métodos (`all`, `find`, `create`, `save`, `delete`) |
| ¿Qué devuelve: arrays u objetos? | Un array normal de PHP con objetos `stdClass` dentro (uno por fila) | Una `Collection` de Laravel con objetos `stdClass` dentro. Por eso para saber si está vacía tuve que usar `isEmpty()` en vez de `!` | Una `Collection` con objetos del modelo `Juego`, que se pueden modificar y guardar directamente |
| ¿Cuál te parece más legible? | El menos legible. Las consultas largas son difíciles de revisar y me equivoqué con el orden de los `?`, con comas en los precios y con paréntesis sin cerrar | Bastante legible, se entiende leyendo los métodos en orden. Cada valor va junto a su columna y no hay que preocuparse del orden | El más legible, se lee casi como una frase. Además rellena `created_at` y `updated_at` solo |
| ¿Cuál usarías en un proyecto real? ¿Por qué? | Solo para alguna consulta muy concreta o complicada que no se pueda hacer bien con los otros | Para consultas de estadísticas o informes, cuando no necesito trabajar con objetos del modelo | Eloquent para casi todo, porque el código es más corto, se entiende mejor, protege con `$fillable` y gestiona las fechas solo |