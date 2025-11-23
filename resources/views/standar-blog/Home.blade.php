@extends('standar-blog/Layout')

@section('title', 'Laravel - Blog')


@section('content')
    <div>
        <h1>Posts</h1>
        <x-lara-link to="{{ route('posts.create') }}">Nuevo Post</x-lara-link>
        
        @if (($posts->total()) === 0)
            <x-dinamyc-alert class="mb-4" type="danger">
                <x-slot name="title">Informe: </x-slot>
                Esta página no dispone de ningun registro por el momento
            </x-dinamyc-alert>
        @else
            <div>
                <small>{{ $posts->total() }} registros encontrados</small>
            </div>
            @foreach (($posts) as $post)
                <x-dinamyc-alert class="mb-4" type="info">
                    <x-slot name="title">
                        <h1 class="mb-1 text-3xl">{{ $post->name }}</h1>
                        <hr class="mt-2 mb-2">
                    </x-slot>
                    <p class="mb-3 text-gray-500 dark:text-gray-400">{{ $post->content }}</p>
                    <small>
                        <x-lara-link to="{{ route('posts.show', $post) }}">Ver mas...</x-lara-link>&nbsp;
                        <x-lara-link to="{{ route('posts.edit', $post) }}">Actualizar</x-lara-link>&nbsp;
                        <x-lara-link to="{{ route('posts.delete', $post) }}">Eliminar</x-lara-link>
                    </small>
                </x-alert>
                <hr class="mt-4">
            @endforeach
            {{ $posts->links() }}
        @endif
    </div>
@endsection