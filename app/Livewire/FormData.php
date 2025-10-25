<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class FormData extends Component
{
    public $email;

    // Lắng nghe sự kiện emailUpdated từ InputFormEmail
    protected $listeners = [
        'emailUpdated' => 'setEmail',
    ];

    // Phương thức xử lý sự kiện emailUpdated
    public function setEmail($email)
    {
        $this->email = $email;
    }

    // Phương thức để xử lý submit
    public function submitForm()
    {
        dd($this->email); // In ra email để kiểm tra
    }

    public function render()
    {
        // for ($i = 1; $i <= 5; $i++) {
        //     $order = Order::create([
        //         'order_code' => 'ORD20240516-' . $i,
        //     ]);

        //     $order->barcode = 'ORD-' . str_pad($order->id, 5, '0', STR_PAD_LEFT);
        //     $order->save();
        // }
        return view('livewire.form-data')->layout('master');
    }
}
