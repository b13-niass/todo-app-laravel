<li class="px-6 py-4 hover:bg-gray-50 transition">
    <div class="flex items-start gap-3">
        <div class="flex-shrink-0 mt-1">
            @if($completed)
                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            @else
                <div class="w-5 h-5 rounded-full border-2 border-gray-300"></div>
            @endif
        </div>

        <div class="flex-grow min-w-0">
            <p class="text-sm font-medium {{ $completed ? 'line-through text-gray-400' : 'text-gray-900' }}">
                {{ $slot }}
            </p>
            <p class="text-xs text-gray-500 mt-1">
                Par {{ $owner }}
            </p>
        </div>

        <div class="flex-shrink-0 flex items-center gap-2">
            <a href="{{ route('todo.show', $todoId) }}"
               class="text-blue-600 hover:text-blue-800 transition p-1"
               title="Voir">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </a>

            @auth
                @if(auth()->user()->todos->contains($todoId))
                    <a href="{{ route('todos.edit', $todoId) }}"
                       class="text-amber-600 hover:text-amber-800 transition p-1"
                       title="Modifier">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </a>

                    <form action="{{ route('todos.destroy', $todoId) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce todo ?')"
                                class="text-red-600 hover:text-red-800 transition p-1"
                                title="Supprimer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                @endif
            @endauth
        </div>
    </div>
</li>
