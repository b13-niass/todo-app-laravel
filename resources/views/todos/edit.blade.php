@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Modifier le Todo</h2>
            <p class="text-gray-600 mt-1">Mettez à jour les détails de votre tâche</p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-8">
            <form action="{{ route('todos.update', $todo) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="type" class="block text-sm font-semibold text-gray-700 mb-2">
                        Catégorie
                    </label>
                    <select name="type" id="type" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('type') border-red-500 @enderror">
                        <option value="personal" {{ old('type', $todo->type) == 'personal' ? 'selected' : '' }}>📌 Personnel</option>
                        <option value="work" {{ old('type', $todo->type) == 'work' ? 'selected' : '' }}>💼 Travail</option>
                        <option value="other" {{ old('type', $todo->type) == 'other' ? 'selected' : '' }}>📋 Autre</option>
                    </select>
                    @error('type')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                        Titre *
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $todo->title) }}" required
                           placeholder="Qu'est-ce qui doit être fait ?"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('title') border-red-500 @enderror">
                    @error('title')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea name="description" id="description" rows="4"
                              placeholder="Ajoutez plus de détails sur cette tâche..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none @error('description') border-red-500 @enderror">{{ old('description', $todo->description) }}</textarea>
                    @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-semibold text-gray-700 mb-2">
                        Date limite *
                    </label>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $todo->due_date->format('Y-m-d')) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('due_date') border-red-500 @enderror">
                    @error('due_date')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="completed" id="completed" {{ old('completed', $todo->completed) ? 'checked' : '' }}
                    class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                    <label for="completed" class="ml-3 text-sm font-medium text-gray-700">
                        Marquer comme terminé
                    </label>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-200">
                    <a href="{{ route('todo.index') }}"
                       class="px-6 py-3 text-gray-700 hover:text-gray-900 font-medium transition">
                        Annuler
                    </a>
                    <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                        Mettre à jour le Todo
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
