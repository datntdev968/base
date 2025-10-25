<?php

namespace App\View\Components;

use Illuminate\View\Component;

class DateRangeFilter extends Component
{
    public $showDateFilter;

    public function __construct($showDateFilter = true)
    {
        $this->showDateFilter = $showDateFilter;
    }

    public function render()
    {
        return view('components.date-range-filter');
    }
}
