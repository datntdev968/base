<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class ProductExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // $users = User::select('id', 'name', 'email', 'created_at')->get();
        $products = DB::table('products')->get();

        return $products->map(function ($product, $index) {
            return [
                'STT'        => $index + 1,
                'brand_id'        => $product->brand_id,
                'name'       => $product->name,
                'price'      => $product->price_original,
                'discount_value' => $product->price_sale,
                'image' => $product->image,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'STT', // Số thứ tự
            'Thương hiệu',
            'Tên', // Tên người dùng
            'Giá gốc', // Địa chỉ email
            'Giá giảm', // Ngày tạo
            'Ảnh'
        ];
    }
}
