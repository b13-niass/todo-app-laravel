<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class TodoCategory extends Component
{
    public function __construct(
        public string $type,
        public $items,
    ) {}

    public function render(): View
    {
        return view('components.todo-category');
    }
}
