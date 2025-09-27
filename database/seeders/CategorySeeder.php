<?php

namespace Database\Seeders;

use App\Enum\Image\CategoryEnum;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => [
                    'en' => 'Transportation',
                    'ar' => 'النقل',
                ],
                'description' => [
                    'en' => 'Public and private transport including buses, taxis, and delivery services.',
                    'ar' => 'وسائل النقل العامة والخاصة مثل الحافلات، سيارات الأجرة، وخدمات التوصيل.',
                ],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/995/995334.png',
            ],
            [
                'name' => [
                    'en' => 'Finance',
                    'ar' => 'المالية',
                ],
                'description' => [
                    'en' => 'Financial services including banking, transfers, and accounting.',
                    'ar' => 'خدمات مالية تشمل البنوك، التحويلات، والمحاسبة.',
                ],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/734/734239.png',
            ],
            [
                'name' => [
                    'en' => 'Legal',
                    'ar' => 'القانونية',
                ],
                'description' => [
                    'en' => 'Legal services such as lawyers, documentation, and consultations.',
                    'ar' => 'خدمات قانونية مثل المحامين، التوثيق، والاستشارات القانونية.',
                ],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/1208/1208147.png',
            ],
            [
                'name' => [
                    'en' => 'Housing',
                    'ar' => 'السكن',
                ],
                'description' => [
                    'en' => 'Housing services including rentals, real estate, and home maintenance.',
                    'ar' => 'خدمات الإسكان مثل الإيجار، العقارات، والصيانة المنزلية.',
                ],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/1312/1312661.png',
            ],
            [
                'name' => [
                    'en' => 'Business',
                    'ar' => 'الأعمال',
                ],
                'description' => [
                    'en' => 'Business services including companies, small projects, and consulting.',
                    'ar' => 'خدمات تجارية تشمل الشركات، المشاريع الصغيرة، والاستشارات.',
                ],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/1933/1933920.png',
            ],];

        foreach ($categories as $category) {
            $exists = Category::where('name->en', $category['name']['en'])
                ->orWhere('name->ar', $category['name']['ar'])
                ->exists();

            if (! $exists) {
                $newCategory = Category::create([
                    'name' => [
                        'en' => $category['name']['en'],
                        'ar' => $category['name']['ar'],
                    ],
                    'description' => [
                        'en' => $category['description']['en'] ?? '',
                        'ar' => $category['description']['ar'] ?? '',
                    ],
                ]);

                $newCategory->addMediaFromUrl($category['image_url'])
                    ->toMediaCollection(CategoryEnum::MAIN_IMAGE_CATEGORY->value);

                echo "✅ Added: " . $category['name']['en'] . "\n";
            } else {
                echo "⚠️ Already exists: " . $category['name']['en'] . "\n";
            }

        }
    }
}
