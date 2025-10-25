<?php

namespace App\Livewire;

use Livewire\Component;

class InputFormEmail extends Component
{
    public $email;

    // Phát sự kiện khi thay đổi email
    public function updatedEmail()
    {
        $this->emit('emailUpdated', $this->email);
    }

    public function render()
    {
        return view('livewire.input-form-email');
    }
}
