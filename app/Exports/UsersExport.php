<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class UsersExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $users = User::select('id', 'name', 'email', 'created_at')->get();

        return $users->map(function ($user, $index) {
            return [
                'STT'        => $index + 1, // Tự động đánh số thứ tự
                'name'       => $user->name,
                'email'      => $user->email,
                'created_at' => \Carbon\Carbon::parse($user->created_at)->format('d/m/Y H:i')
            ];
        });
    }

    public function headings(): array
    {
        return [
            'STT', // Số thứ tự
            'Tên', // Tên người dùng
            'Email', // Địa chỉ email
            'Ngày tạo', // Ngày tạo
        ];
    }
}
