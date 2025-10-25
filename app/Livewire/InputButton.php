<?php

namespace App\Livewire;

use Livewire\Component;

class InputButton extends Component
{
    public $inputValue = ''; // Biến lưu giá trị input

    public function render()
    {
        return view('livewire.input-button');
    }

    public function checkInput()
    {
        // Kiểm tra input nếu cần thiết
    }
}
