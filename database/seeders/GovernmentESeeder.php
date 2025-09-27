<?php

namespace Database\Seeders;

use App\Enum\Image\EntitiesEnum;
use App\Models\GovernmentEntity;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GovernmentESeeder extends Seeder
{

    public function run(): void
    {
        $entities = [
            [
                'name_en' => 'Ministry of Interior',
                'name_ar' => 'وزارة الداخلية',
                'phone' => '09' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/3104/3104793.png',
            ],
            [
                'name_en' => 'Ministry of Defence',
                'name_ar' => 'وزارة الدفاع',
                'phone' => '09' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/3104/3104794.png',
            ],
            [
                'name_en' => 'Ministry of Foreign Affairs and Expatriates',
                'name_ar' => 'وزارة الخارجية والمغتربين',
                'phone' => '09' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/3104/3104795.png',
            ],
            [
                'name_en' => 'Ministry of Justice',
                'name_ar' => 'وزارة العدل',
                'phone' => '09' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/3104/3104796.png',
            ],
            [
                'name_en' => 'Ministry of Awqaf',
                'name_ar' => 'وزارة الأوقاف',
                'phone' => '09' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/3104/3104797.png',
            ],
            [
                'name_en' => 'Ministry of Higher Education',
                'name_ar' => 'وزارة التعليم العالي',
                'phone' => '09' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/3104/3104798.png',
            ],
            [
                'name_en' => 'Ministry of Social and Labour Affairs',
                'name_ar' => 'وزارة الشؤون الاجتماعية والعمل',
                'phone' => '09' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/3104/3104799.png',
            ],
            [
                'name_en' => 'Ministry of Finance',
                'name_ar' => 'وزارة المالية',
                'phone' => '09' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/3104/3104800.png',
            ],
            [
                'name_en' => 'Ministry of Economy and Foreign Trade',
                'name_ar' => 'وزارة الاقتصاد والتجارة الخارجية',
                'phone' => '09' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/3104/3104801.png',
            ],
            [
                'name_en' => 'Ministry of Health',
                'name_ar' => 'وزارة الصحة',
                'phone' => '09' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/3104/3104802.png',
            ],

        ];

        foreach ($entities as $entity) {
            $exists = GovernmentEntity::where('name->en', $entity['name_en'])
                ->orWhere('name->ar', $entity['name_ar'])
                ->exists();

            if (! $exists) {
                $newEntity = GovernmentEntity::create([
                    'name' => [
                        'en' => $entity['name_en'],
                        'ar' => $entity['name_ar'],
                    ],
                    'phone' => $entity['phone'],


                ]);
                $newEntity->addMediaFromUrl($entity['image_url'])
                    ->toMediaCollection(EntitiesEnum::Entities->value);

                echo "✅ Added: " . $entity['name_en'] . "\n";
            } else {
                echo "⚠️ Already exists: " . $entity['name_en'] . "\n";
            }
        }
    }
}
