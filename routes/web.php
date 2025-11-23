<?php

use App\Enums\ActionEnum;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

/**
 * @todo
 * 
 * Implementar funcionalidad de slugs
 * Implementar la asignacion masiva (que no necesites definir campo por campo para insertar o actualizar)
 * implementar validaciones a nivel de backend
 */

Route::get('/', [HomeController::class, 'index'])->name('home');

/* Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard'); */



/* Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::get('/posts/{post?}/edit', [PostController::class, 'edit'])->name('posts.edit');
Route::get('/posts/{post?}/delete', [PostController::class, 'delete'])->name('posts.delete');

Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy'); */

Route::resource('posts', PostController::class)->parameters([
    'posts' => 'post'
])->names('posts');
Route::get('/posts/{post?}/delete', [PostController::class, 'delete'])->name('posts.delete');

Route::get('prueba', function () {
    // Crear nuevo post
    /* $post = new Post();
    $post->name = 'Una Heroina 4';
    $post->content = 'Esta es la historia de una heroina';
    $post->category = 'Historias geniales';
    $post->save();
    return $post; */
    // return 'Hola desde la ruta de pruebas';

    // Actualizar un post
    /* $post = Post::find(1);
    $post->category = 'Historias';
    $post->save(); */

    var_dump(app('config')->get('app.faker_locale'));exit;
    // Base select
    $post = Post::where('category', 'Historias')->select(['id', 'name', 'category', 'content'])->orderBy('id', 'DESC')->get();

    // Eliminar registro
    // $post = Post::all();
    // $post->delete();
    return $post;
});

require __DIR__.'/settings.php';
