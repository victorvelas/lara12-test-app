<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DinamycAlert extends Component
{

    public string $class;
    /**
     * Create a new component instance.
     */
    public function __construct(string $type = 'info')
    {
        $this->class = match($type) {
            'info' => 'text-blue-800 bg-blue-50 dark:bg-gray-800 dark:text-blue-400',
            'danger' => 'text-red-800 bg-red-50 dark:bg-gray-800 dark:text-red-400',
            'success' => 'text-green-800 bg-green-50 dark:bg-gray-800 dark:text-green-400',
            'warning' => 'text-yellow-800 bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300',
            default => 'text-gray-800 bg-gray-50 dark:bg-gray-800 dark:text-gray-300'
        };
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.dinamyc-alert');
    }
}
