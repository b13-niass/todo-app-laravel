@extends('layouts.app')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Mes Todos</h2>
            <p class="text-gray-600 mt-1">Gérez et organisez vos tâches efficacement</p>
        </div>

        @auth
            <a href="{{ route('todo.create') }}"
               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Ajouter un Todo
            </a>
        @else
            <a href="{{ route('sign-in') }}"
               class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition">
                Connectez-vous pour ajouter des Todos
            </a>
        @endauth
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @if(isset($todos['work']) && $todos['work']->count() > 0)
            <x-todo-category type="Travail" :items="$todos['work']" />
        @endif

        @if(isset($todos['personal']) && $todos['personal']->count() > 0)
            <x-todo-category type="Personnel" :items="$todos['personal']" />
        @endif

        @if(isset($todos['other']) && $todos['other']->count() > 0)
            <x-todo-category type="Autre" :items="$todos['other']" />
        @endif
    </div>

    @if((!isset($todos['work']) || $todos['work']->count() === 0) &&
        (!isset($todos['personal']) || $todos['personal']->count() === 0) &&
        (!isset($todos['other']) || $todos['other']->count() === 0))
        <div class="text-center py-16">
            <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <h3 class="mt-4 text-xl font-medium text-gray-900">Aucun todo pour le moment</h3>
            <p class="mt-2 text-gray-500">Commencez par créer votre premier todo !</p>
        </div>
    @endif
@endsection
