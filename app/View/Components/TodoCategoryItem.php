<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class TodoCategoryItem extends Component
{
    public function __construct(
        public int $todoId,
        public string $owner,
        public bool $completed = false,
    ) {}

    public function render(): View
    {
        return view('components.todo-category.item');
    }
}
