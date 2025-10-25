<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Đảm bảo rằng các trường cần được phép gán một cách đại trà (mass assignment)
    protected $fillable = [
        'name',           // Thêm 'name' vào đây
        'description',
        'price',
        'image',
    ];

    // Hoặc nếu bạn không muốn sử dụng $fillable, bạn có thể dùng $guarded để bảo vệ các trường không cho phép mass assignment
    // protected $guarded = []; // Dùng nếu bạn muốn cho phép tất cả các trường
}
