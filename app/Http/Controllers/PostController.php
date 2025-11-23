<?php

namespace App\Http\Controllers;

use App\Enums\ActionEnum;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PostController extends Controller
{

    private Post $model;

    public function __construct()
    {
        $this->model = new Post();
    }
    
    public function index() : View
    {
        $posts = $this->model->fetchAll();
        return view('standar-blog.Home', [
            'posts' => $posts,
        ]);
    }

    public function create() { 
        return $this->show(null, ActionEnum::SAVE->value); 
    }
    
    public function edit(Post $post) { 
        return $this->show($post, ActionEnum::EDIT->value); 
    }
    public function delete(Post $post) { 
        return $this->show($post, ActionEnum::DELETE->value); 
    }

    public function show(null|Post $post, ?string $action = null)
    {
        // $post = Post::find($id);
        $action ??= 'show';
        $route = $action === 'show' ? 'standar-blog.posts.show' : 'standar-blog.posts.save';
        return view($route, [
            'action' => ActionEnum::tryFrom($action),
            'post' => $post
        ]);
    }

    public function store(Request $req) 
    {
        return $this->handleFormSubmit(new Post(), $req, function () { return redirect()->route('posts.index'); });
    }

    public function update(Request $req, Post $post) 
    {
        return $this->handleFormSubmit($post, $req, function () use ($req, $post) { return redirect('/posts/'.$req->id)->route('posts.show', $post);  });
    }

    public function destroy(Request $req, Post $post) 
    {
        return $this->handleFormSubmit($post, $req, function () { return redirect()->route('posts.index'); });
    }

    public function handleFormSubmit($post, Request $req, callable $onSave) 
    {
        if ($req->action !== ActionEnum::DELETE->value) {
            $post->name = $req->name;
            $post->category = $req->category;
            $post->content = $req->content;
        }
        call_user_func([$post, $req->action === ActionEnum::DELETE->value ? 'delete' : 'save']);
        return call_user_func($onSave);
    }
}
