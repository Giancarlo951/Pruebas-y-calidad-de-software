<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::controller(PostController::class)->group(function() {
    Route::get('posts', 'index')->name('posts.index');
    Route::get('posts/create', 'create')->name('posts.create');
    Route::post('posts', 'store')->name('posts.store');
    Route::get('posts/{post}', 'show')->name('posts.show');
    Route::get('posts/{post}/edit', 'edit')->name('posts.edit');
    Route::put('posts/{post}', 'update')->name('posts.update');
    Route::delete('posts/{post}', 'destroy')->name('posts.destroy');
});
ROUTE::resource('articulos', PostController::class)->name('posts');

Route::get('/', function () {
    return "hola desde la pagina de inicio";


// Ruta para mostrar el listado de registros
Route::get('/posts', [PostController::class, 'index']);

// Ruta para mostrar un formulario para crear un registro
Route::get('/posts/create', [PostController::class, 'create']);

// Ruta para guardar un nuevo registro
Route::post('/posts', [PostController::class, 'store']);

// Ruta para mostrar un registro elegido
Route::get('/posts/{post}', [PostController::class, 'show']);

// Ruta para mostrar un formulario para editar un registro seleccionado
Route::get('/posts/{post}/edit', [PostController::class, 'edit']);

// Ruta para actualizar los datos de un registro
Route::put('/posts/{post}', [PostController::class, 'update']);

// Ruta para eliminar un registro seleccionado
Route::delete('/posts/{post}', [PostController::class, 'destroy']);

Route::get('/contacto', function () {
    return "hola desde la pagina de contacto";
});

Route::get('/cursos/informacion', function () {
    return "aqui podras enconctrar toda la informacion de nuestros cursos";
})->name('cursos.informacion');

Route::match(['get', 'post'], '/contacto', function () {
    return "Hola desde la página de contacto usando el método GET o POST";
});

// Ruta con parámetros

Route::get('/cursos/{curso}/{categoria}', function ($curso, $categoria) {
    return "Bienvenido al curso: $curso, categoría: $categoria";
})->whereAlpha('curso')->whereAlpha('categoria')->whereIn('curso',['php', 'laravel', 'vue']);


// Ruta con parámetros
Route::get('/cursos/{curso}/{categoria}', function ($curso, $categoria = null) {
    if ($categoria) {
        return "Bienvenido al curso: $curso de la categoría: $categoria";
    } else {
        return "Bienvenido al curso: $curso";
    }
});

Route::get('/cursos/{id}', function ($id) {
    return "Bienvenido al curso con ID: $id";
})->name('cursos.show');

// Ruta para mostrar el listado de registros
Route::get('/posts', function () {
    return "Hola desde la página de posts";
});

// Ruta para mostrar un formulario para crear un registro
Route::get('/posts/create', function () {
    return "Hola desde la página para crear posts";
});

Route::post('/posts', function () {
    return "Aqui se procesará el formulario para crear un nuevo post";
});

// Ruta para mostrar un registro
Route::get('/posts/{post}', function ($post) {
    return "Aquí se mostrará el post: $post";
});

Route::get('/posts/{post}/edit', function ($post) {
    return "Aquí se mostrará el formulario para editar el post: $post";
});

Route::put('/posts/{post}', function ($post) {
    return "Aquí se procesará el formulario para editar el post: $post";
});

Route::delete('/posts/{post}', function ($post) {
    return "Aquí se procesará la eliminación del post: $post";
});

Route::get('/posts', [PostController::class, 'index']);
}); 