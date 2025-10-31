<div class="bg-white rounded-xl shadow-md hover:shadow-lg transition border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r
        {{ $type === 'Travail' ? 'from-blue-50 to-blue-100' : '' }}
        {{ $type === 'Personnel' ? 'from-purple-50 to-purple-100' : '' }}
        {{ $type === 'Autre' ? 'from-gray-50 to-gray-100' : '' }}">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold
                {{ $type === 'Travail' ? 'text-blue-700' : '' }}
                {{ $type === 'Personnel' ? 'text-purple-700' : '' }}
                {{ $type === 'Autre' ? 'text-gray-700' : '' }}">
                {{ $type }}
            </h3>
            <span class="px-3 py-1 text-sm font-semibold rounded-full
                {{ $type === 'Travail' ? 'bg-blue-200 text-blue-800' : '' }}
                {{ $type === 'Personnel' ? 'bg-purple-200 text-purple-800' : '' }}
                {{ $type === 'Autre' ? 'bg-gray-200 text-gray-800' : '' }}">
                {{ $items->count() }}
            </span>
        </div>
    </div>

    <ul class="divide-y divide-gray-200">
        @foreach($items as $item)
            <x-todo-category.item
                :todo-id="$item->id"
                :owner="$item->user->name"
                :completed="$item->completed"
                :type="$type"
            >
                {{ $item->title }}
            </x-todo-category.item>
        @endforeach
    </ul>
</div>
