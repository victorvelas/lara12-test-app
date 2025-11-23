@extends('standar-blog/Layout')

@section('title', 'Crear Post');

@section('content')
    <div>
        <h1>{{ $action->getText() }} Post</h1>
        <x-lara-link to="{{ route('posts.index') }}">Volver a posts <-&nbsp;</x-lara-link>
    </div>
    <x-lara-form 
        action="{{ route('posts.'.($action->getMethod(true)), ($post ?? null)) }}" 
        method="{{ $action->getMethod() }}"
    >
        <x-slot name="buttons">
            <div>
                @if ($action->value !== 'create')
                    <input type="hidden" name="id" value="{{ $post->id }}" />
                @endif
                <input type="hidden" name="action" value="{{ $action->value }}" />
                <input 
                type="submit" 
                value="{{ $action->getText() }}" 
                class="px-3 py-2 text-xs font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                />
            </div>
        </x-slot>
        <div>
            <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Título</label>
            <input 
                type="text" 
                name="name" 
                id="name" 
                value="{{ $post->name ?? '' }}" 
                autocomplete="off" 
                class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500" 
            />
        </div>
        <div>
            <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Categoría</label>
            <input 
                type="text" 
                name="category" 
                id="category" 
                value="{{ $post->category ?? '' }}" 
                autocomplete="off" 
                class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500" 
            />
        </div>
        <div>
            <label for="content" class="block mb-2 text-sm font-medium text-gray-900">Contenido</label>
            <textarea name="content" id="content" cols="30" rows="10" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500">{{ $post->content ?? '' }}</textarea>
        </div>
        <br>
    </x-lara-form>
@endsection