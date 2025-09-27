<?php

namespace Database\Seeders;

use App\Enum\Image\CategoryEnum;
use App\Enum\Image\SubcategoryEnum;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubcategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subcategories = [
            // 🏥 Healthcare
            [
                'category_id' => 1,
                'name' => ['en' => 'Hospitals', 'ar' => 'المستشفيات'],
                'description' => ['en' => 'Public and private hospitals offering inpatient and emergency care.', 'ar' => 'المستشفيات العامة والخاصة التي تقدم خدمات الطوارئ والرعاية الداخلية.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/2957/2957839.png',
            ],
            [
                'category_id' => 1,
                'name' => ['en' => 'Clinics', 'ar' => 'العيادات'],
                'description' => ['en' => 'Outpatient clinics for general and specialized medical consultations.', 'ar' => 'عيادات خارجية للاستشارات الطبية العامة والمتخصصة.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/2752/2752130.png',
            ],
            [
                'category_id' => 1,
                'name' => ['en' => 'Pharmacies', 'ar' => 'الصيدليات'],
                'description' => ['en' => 'Licensed pharmacies providing medications and health products.', 'ar' => 'صيدليات مرخصة توفر الأدوية والمنتجات الصحية.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/5224/5224012.png',
            ],
            [
                'category_id' => 1,
                'name' => ['en' => 'Emergency Services', 'ar' => 'خدمات الطوارئ'],
                'description' => ['en' => 'Ambulance and emergency response units for urgent medical cases.', 'ar' => 'وحدات إسعاف واستجابة طارئة للحالات الطبية العاجلة.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/4325/4325999.png',
            ],

            // 🎓 Education
            [
                'category_id' => 2,
                'name' => ['en' => 'Schools', 'ar' => 'المدارس'],
                'description' => ['en' => 'Primary and secondary schools offering formal education.', 'ar' => 'المدارس الابتدائية والثانوية التي تقدم التعليم النظامي.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/4720/4720451.png',
            ],
            [
                'category_id' => 2,
                'name' => ['en' => 'Universities', 'ar' => 'الجامعات'],
                'description' => ['en' => 'Higher education institutions offering degrees and research.', 'ar' => 'مؤسسات التعليم العالي التي تقدم شهادات جامعية وأبحاث.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png',
            ],
            [
                'category_id' => 2,
                'name' => ['en' => 'Vocational Training', 'ar' => 'التدريب المهني'],
                'description' => ['en' => 'Centers offering practical skills and job-oriented training.', 'ar' => 'مراكز تقدم مهارات عملية وتدريب مهني موجه لسوق العمل.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/1077/1077046.png',
            ],

            // 🚗 Transportation
            [
                'category_id' => 3,
                'name' => ['en' => 'Public Transport', 'ar' => 'النقل العام'],
                'description' => ['en' => 'Bus, metro, and shared transport systems.', 'ar' => 'أنظمة الحافلات والمترو والنقل المشترك.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/995/995334.png',
            ],
            [
                'category_id' => 3,
                'name' => ['en' => 'Vehicle Registration', 'ar' => 'تسجيل المركبات'],
                'description' => ['en' => 'Government services for registering vehicles.', 'ar' => 'خدمات حكومية لتسجيل المركبات.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/1087/1087926.png',
            ],
            [
                'category_id' => 3,
                'name' => ['en' => 'Driving Licenses', 'ar' => 'رخص القيادة'],
                'description' => ['en' => 'Issuance and renewal of driving licenses.', 'ar' => 'إصدار وتجديد رخص القيادة.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/1087/1087929.png',
            ],

            // 💰 Finance
            [
                'category_id' => 4,
                'name' => ['en' => 'Banking', 'ar' => 'الخدمات المصرفية'],
                'description' => ['en' => 'Bank accounts, loans, and financial services.', 'ar' => 'الحسابات البنكية، القروض، والخدمات المالية.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/734/734239.png',
            ],
            [
                'category_id' => 4,
                'name' => ['en' => 'Taxes', 'ar' => 'الضرائب'],
                'description' => ['en' => 'Tax filing, payment, and consultation services.', 'ar' => 'خدمات تقديم ودفع الضرائب والاستشارات الضريبية.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/2331/2331970.png',
            ],
            [
                'category_id' => 4,
                'name' => ['en' => 'Investments', 'ar' => 'الاستثمارات'],
                'description' => ['en' => 'Investment opportunities and financial planning.', 'ar' => 'فرص الاستثمار والتخطيط المالي.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/2331/2331947.png',
            ],

            // ⚖️ Legal
            [
                'category_id' => 5,
                'name' => ['en' => 'Court Services', 'ar' => 'خدمات المحاكم'],
                'description' => ['en' => 'Judicial services including case filing and hearings.', 'ar' => 'خدمات قضائية تشمل تقديم القضايا والجلسات.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/1208/1208147.png',
            ],
            [
                'category_id' => 5,
                'name' => ['en' => 'Notary', 'ar' => 'التوثيق'],
                'description' => ['en' => 'Document authentication and notarization.', 'ar' => 'توثيق المستندات وتصديقها قانونيًا.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/2917/2917995.png',
            ],
            [
                'category_id' => 5,
                'name' => ['en' => 'Legal Aid', 'ar' => 'المساعدة القانونية'],
                'description' => ['en' => 'Free or subsidized legal assistance.', 'ar' => 'مساعدات قانونية مجانية أو مدعومة.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/2917/2917996.png',
            ],

            // 🏠 Housing
            [
                'category_id' => 5,
                'name' => ['en' => 'Real Estate', 'ar' => 'العقارات'],
                'description' => ['en' => 'Property buying, selling, and rental services.', 'ar' => 'خدمات بيع وشراء وتأجير العقارات.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/1312/1312661.png',
            ],
            [
                'category_id' => 5,
                'name' => ['en' => 'Utilities', 'ar' => 'المرافق'],
                'description' => ['en' => 'Electricity, water, and gas services.', 'ar' => 'خدمات الكهرباء والمياه والغاز.'],
                'image_url' => 'https://cdn-icons-png.flaticon.com/512/2913/2913954.png',
            ],
        ];
        foreach ($subcategories as $subcategory) {
            $exists = Subcategory::where('name->en', $subcategory['name']['en'])
                ->orWhere('name->ar', $subcategory['name']['ar'])
                ->exists();

            if (!$exists) {
                $newCategory = Subcategory::create([
                    'name' => [
                        'en' => $subcategory['name']['en'],
                        'ar' => $subcategory['name']['ar'],
                    ],
                    'description' => [
                        'en' => $subcategory['description']['en'] ?? '',
                        'ar' => $subcategory['description']['ar'] ?? '',
                    ],
                    'category_id' => $subcategory['category_id'],
                ]);

                $newCategory->addMediaFromUrl($subcategory['image_url'])
                    ->toMediaCollection(SubcategoryEnum::Subcategory->value);

                echo "✅ Added: " . $subcategory['name']['en'] . "\n";
            } else {
                echo "⚠️ Already exists: " . $subcategory['name']['en'] . "\n";
            }
        }
        }
}
