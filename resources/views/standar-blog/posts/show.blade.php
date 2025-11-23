@extends('standar-blog/Layout')

@section('content')
    <div>
        <x-lara-link to="/posts">Volver a posts <-&nbsp;</x-lara-link>
        <h1>{{ $post->name }}</h1>
        <p>
            <b>Categoría: </b> <small>{{ $post->category }}</small>
        </p>
        <main>
            {{ $post->content }}
        </main>
        <x-lara-link to="/posts/{{ $post->id }}/edit">Editar posts</x-lara-link>&nbsp;
        <x-lara-link to="/posts/{{ $post->id }}/delete">Eliminar posts</x-lara-link>
    </div>
@endsection