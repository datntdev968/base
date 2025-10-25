<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\File;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(100)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $faker = Faker::create('vi_VN');

        // Tạo vài thư mục gốc
        $rootFolders = [
            'Sản phẩm',
            'Banner',
            'Avatar',
            'Tài liệu',
            'Khác',
        ];

        $folderModels = [];

        foreach ($rootFolders as $folder) {
            $folderModels[] = File::create([
                'name' => $folder,
                'type' => 'folder',
            ]);
        }

        // Tạo sub-folder cho mỗi folder gốc
        foreach ($folderModels as $folder) {
            for ($i = 0; $i < rand(1, 3); $i++) {
                $sub = $folder->children()->create([
                    'name' => $faker->word(),
                    'type' => 'folder',
                ]);

                // Thêm file trong sub-folder
                for ($j = 0; $j < rand(5, 15); $j++) {
                    $name = $faker->words(rand(2, 4), true);
                    $slug = Str::slug($name);
                    $exts = ['jpg', 'png', 'jpeg', 'webp'];
                    $ext = $faker->randomElement($exts);

                    $sub->children()->create([
                        'name'      => ucfirst($name),
                        'type'      => 'file',
                        'mime_type' => "image/{$ext}",
                        'size'      => $faker->numberBetween(100, 5000), // KB
                        'width'     => $faker->numberBetween(400, 2000),
                        'height'    => $faker->numberBetween(400, 2000),
                        'path'      => "/uploads/{$slug}.{$ext}",
                        'alt_text'  => "Ảnh minh họa {$name}",
                    ]);
                }
            }
        }
    }
}
