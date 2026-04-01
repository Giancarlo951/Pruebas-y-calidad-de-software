<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{
   public function index()
   {    
        return "hola desde la pagina de posts";
   }
   // Método para mostrar un formulario para crear un registro
public function create() {
    return "Aqui se mostrará el formulario para crear un post";
}

// Método para guardar un nuevo registro
public function store() {
    return "Aqui se procesará el formulario para crear un post";
}

// Método para mostrar un registro elegido
public function show($post) {
    return "Aqui se mostrará el post: $post";
}

// Método para mostrar un formulario para editar un registro seleccionado
public function edit($post) {
    return "Aqui se mostrará el formulario para editar un post: $post";
}

// Método para actualizar los datos de un registro
public function update($post) {
    return "Aqui se procesará el formulario para editar el post: $post";
}

// Método para eliminar un registro seleccionado
public function destroy($post) {
    return "Aqui se eliminará el post: $post";
}
}
