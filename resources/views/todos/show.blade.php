@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('todo.index') }}"
               class="inline-flex items-center text-gray-600 hover:text-gray-900 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Retour à la liste
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r
                {{ $todo->type === 'work' ? 'from-blue-50 to-blue-100' : '' }}
                {{ $todo->type === 'personal' ? 'from-purple-50 to-purple-100' : '' }}
                {{ $todo->type === 'other' ? 'from-gray-50 to-gray-100' : '' }}">
                <div class="flex items-start justify-between">
                    <div class="flex-grow">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                {{ $todo->type === 'work' ? 'bg-blue-200 text-blue-800' : '' }}
                                {{ $todo->type === 'personal' ? 'bg-purple-200 text-purple-800' : '' }}
                                {{ $todo->type === 'other' ? 'bg-gray-200 text-gray-800' : '' }}">
                                {{ $todo->type === 'work' ? 'Travail' : ($todo->type === 'personal' ? 'Personnel' : 'Autre') }}
                            </span>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                {{ $todo->completed ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $todo->completed ? '✓ Terminé' : '⏳ En cours' }}
                            </span>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 {{ $todo->completed ? 'line-through' : '' }}">
                            {{ $todo->title }}
                        </h2>
                    </div>

                    @auth
                        @if(auth()->id() === $todo->user_id)
                            <a href="{{ route('todos.edit', $todo) }}"
                               class="ml-4 px-4 py-2 bg-white hover:bg-gray-50 border border-gray-300 text-gray-700 font-medium rounded-lg transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Modifier
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="px-8 py-6 space-y-6">
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-2">Description</h3>
                    <p class="text-gray-900 text-lg leading-relaxed">
                        {{ $todo->description ?? 'Aucune description fournie.' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-gray-200">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Date limite</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $todo->due_date->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Créé par</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $todo->user->name }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Créé le</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $todo->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
