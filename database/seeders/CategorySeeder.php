<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Văn học', 'slug' => 'van-hoc', 'description' => 'Sách về văn học, tiểu thuyết, truyện ngắn'],
            ['name' => 'Khoa học', 'slug' => 'khoa-hoc', 'description' => 'Sách về khoa học tự nhiên'],
            ['name' => 'Kỹ thuật', 'slug' => 'ky-thuat', 'description' => 'Sách công nghệ và kỹ thuật'],
            ['name' => 'Kinh tế', 'slug' => 'kinh-te', 'description' => 'Sách về kinh tế và quản lý'],
            ['name' => 'Lịch sử', 'slug' => 'lich-su', 'description' => 'Sách về lịch sử'],
            ['name' => 'Tâm lý', 'slug' => 'tam-ly', 'description' => 'Sách về tâm lý học'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
