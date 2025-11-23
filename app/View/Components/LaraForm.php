<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class LaraForm extends Component
{

    public string $method;
    public string $action;
    /**
     * Create a new component instance.
     */
    public function __construct(string $action, string $method)
    {
        $this->method = $method;
        $this->action = $action;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.lara-form');
    }
}
