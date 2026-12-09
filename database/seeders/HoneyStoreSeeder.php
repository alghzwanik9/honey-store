<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogService;
use Illuminate\Database\Seeder;

class HoneyStoreSeeder extends Seeder
{
    /**
     * Seed the Riwaa Honey (متجر رِواء) categories, individual products, and 20 promotional bundles.
     */
    public function run(): void
    {
        $categoriesData = [
            ['name' => 'عسل السدر', 'slug' => 'aasl-alsdr', 'image' => '/images/products/sidr-salam.jpeg'],
            ['name' => 'عسل السمرة', 'slug' => 'aasl-alsmr', 'image' => '/images/products/talh-samra.jpeg'],
            ['name' => 'عسل الطلح', 'slug' => 'aasl-altlh', 'image' => '/images/products/talh-samra.jpeg'],
            ['name' => 'عسل المجرى', 'slug' => 'aasl-almgr', 'image' => '/images/products/majra.jpeg'],
            ['name' => 'عسل السلام', 'slug' => 'aasl-alslam', 'image' => '/images/products/sidr-salam.jpeg'],
            ['name' => 'عسل الضهيانة', 'slug' => 'aasl-aldhyan', 'image' => '/images/products/dahyana.jpeg'],
            ['name' => 'عسل الزهور', 'slug' => 'aasl-alzhor', 'image' => '/images/products/moringa.jpeg'],
            ['name' => 'حبوب اللقاح', 'slug' => 'hbob-allkah', 'image' => null],
            ['name' => 'غذاء ملكات النحل', 'slug' => 'ghthaaa-mlkat-alnhl', 'image' => null],
            ['name' => 'شمع العسل', 'slug' => 'beeswax', 'image' => null],
            ['name' => 'العروض', 'slug' => 'offers', 'image' => '/images/products/sidr-salam.jpeg'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'image' => $cat['image'],
                ]
            );
        }

        // Update legacy existing categories in production DB if present
        Category::where('slug', 'aasl-smr')->update(['image' => '/images/products/talh-samra.jpeg']);
        Category::where('slug', 'aasl-almorynka')->update(['image' => '/images/products/moringa.jpeg']);

        // Remove legacy demo slugs if present and unused by orders
        Product::query()
            ->whereIn('slug', [
                'sidr-honey',
                'flower-honey',
                'black-forest-honey',
                'honey-spoon',
                'royal-gift-box',
                'royal-sidr-honey',
                'mountain-sidr-honey',
                'black-talh-honey',
                'wildflower-honey',
                'lavender-honey',
                'pure-acacia-honey',
            ])
            ->whereDoesntHave('orderItems')
            ->delete();

        $individualProducts = [
            // عسل السدر
            [
                'category' => 'aasl-alsdr',
                'name' => 'عسل السدر - 1 كيلو',
                'slug' => 'sidr-1kg',
                'weight' => '1 كيلو',
                'price' => 350.00,
                'description' => 'عسل سدر طبيعي فاخر من متجر رِواء، يتميز برائحته العطرية القوية ونكهته الغنية وفوائده في دعم المناعة والصحة العامة.',
            ],
            [
                'category' => 'aasl-alsdr',
                'name' => 'عسل السدر - نص كيلو',
                'slug' => 'sidr-500g',
                'weight' => '500 جرام',
                'price' => 175.00,
                'description' => 'عسل سدر طبيعي فاخر عبوة نصف كيلو من متجر رِواء، غني بمضادات الأكسدة ومناسب للاستخدام اليومي.',
            ],
            [
                'category' => 'aasl-alsdr',
                'name' => 'عسل السدر - ربع كيلو',
                'slug' => 'sidr-250g',
                'weight' => '250 جرام',
                'price' => 87.00,
                'description' => 'عسل سدر طبيعي فاخر عبوة ربع كيلو من متجر رِواء، مثالي للتجربة أو الإهداء.',
            ],

            // عسل الطلح
            [
                'category' => 'aasl-altlh',
                'name' => 'عسل الطلح - 1 كيلو',
                'slug' => 'talh-1kg',
                'weight' => '1 كيلو',
                'price' => 350.00,
                'description' => 'عسل طلح بري أصلي من متجر رِواء بلونه العنبري الداكن، خيار ممتاز لراحة المعدة والقولون والجهاز الهضمي.',
            ],
            [
                'category' => 'aasl-altlh',
                'name' => 'عسل الطلح - نص كيلو',
                'slug' => 'talh-500g',
                'weight' => '500 جرام',
                'price' => 175.00,
                'description' => 'عسل طلح بري أصلي عبوة نصف كيلو من متجر رِواء، مناسب لدعم صحة الجهاز الهضمي والقولون.',
            ],
            [
                'category' => 'aasl-altlh',
                'name' => 'عسل الطلح - ربع كيلو',
                'slug' => 'talh-250g',
                'weight' => '250 جرام',
                'price' => 87.00,
                'description' => 'عسل طلح بري أصلي عبوة ربع كيلو من متجر رِواء بجودة طبيعية مضمونة.',
            ],

            // عسل السمرة
            [
                'category' => 'aasl-alsmr',
                'name' => 'عسل السمرة - 1 كيلو',
                'slug' => 'samra-1kg',
                'weight' => '1 كيلو',
                'price' => 250.00,
                'description' => 'عسل سمرة طبيعي داكن من متجر رِواء غني بالمعادن والحديد، مثالي لدعم النشاط وصحة الدم والجهاز التنفسي.',
            ],
            [
                'category' => 'aasl-alsmr',
                'name' => 'عسل السمرة - نص كيلو',
                'slug' => 'samra-500g',
                'weight' => '500 جرام',
                'price' => 125.00,
                'description' => 'عسل سمرة طبيعي داكن عبوة نصف كيلو من متجر رِواء بقوام كثيف ونكهة قوية مميزة.',
            ],
            [
                'category' => 'aasl-alsmr',
                'name' => 'عسل السمرة - ربع كيلو',
                'slug' => 'samra-250g',
                'weight' => '250 جرام',
                'price' => 62.50,
                'description' => 'عسل سمرة طبيعي داكن عبوة ربع كيلو من متجر رِواء بنسبة سكروز منخفضة وجودة عالية.',
            ],

            // عسل السلام
            [
                'category' => 'aasl-alslam',
                'name' => 'عسل السلام - 1 كيلو',
                'slug' => 'salam-1kg',
                'weight' => '1 كيلو',
                'price' => 300.00,
                'description' => 'عسل سلام طبيعي خفيف ولطيف على المعدة من متجر رِواء، مناسب للكبار والأطفال فوق سنة ولترطيب الحلق.',
            ],
            [
                'category' => 'aasl-alslam',
                'name' => 'عسل السلام - نص كيلو',
                'slug' => 'salam-500g',
                'weight' => '500 جرام',
                'price' => 150.00,
                'description' => 'عسل سلام طبيعي صافي عبوة نصف كيلو من متجر رِواء بمذاق حلو خفيف ومحبب.',
            ],
            [
                'category' => 'aasl-alslam',
                'name' => 'عسل السلام - ربع كيلو',
                'slug' => 'salam-250g',
                'weight' => '250 جرام',
                'price' => 75.00,
                'description' => 'عسل سلام طبيعي عبوة ربع كيلو من متجر رِواء نقي وخالٍ من الإضافات.',
            ],

            // عسل الضهيانة
            [
                'category' => 'aasl-aldhyan',
                'name' => 'عسل الضهيانة - 1 كيلو',
                'slug' => 'dhayana-1kg',
                'weight' => '1 كيلو',
                'price' => 250.00,
                'description' => 'عسل ضهيانة جبلي فاخر من متجر رِواء بنكهة برية منعشة وقوام كريمي ناعم.',
            ],
            [
                'category' => 'aasl-aldhyan',
                'name' => 'عسل الضهيانة - نص كيلو',
                'slug' => 'dhayana-500g',
                'weight' => '500 جرام',
                'price' => 125.00,
                'description' => 'عسل ضهيانة جبلي عبوة نصف كيلو من متجر رِواء مفيد للجهاز الهضمي وتنقية الجسم.',
            ],
            [
                'category' => 'aasl-aldhyan',
                'name' => 'عسل الضهيانة - ربع كيلو',
                'slug' => 'dhayana-250g',
                'weight' => '250 جرام',
                'price' => 62.50,
                'description' => 'عسل ضهيانة جبلي عبوة ربع كيلو من متجر رِواء طبيعي 100%.',
            ],

            // عسل المجرى
            [
                'category' => 'aasl-almgr',
                'name' => 'عسل المجرى - 1 كيلو',
                'slug' => 'majra-1kg',
                'weight' => '1 كيلو',
                'price' => 800.00,
                'description' => 'عسل المجرى الأبيض النادر الفاخر من متجر رِواء، يتميز بقوامه الكريمي المتبلور طبيعياً وطاقته العالية.',
            ],
            [
                'category' => 'aasl-almgr',
                'name' => 'عسل المجرى - نص كيلو',
                'slug' => 'majra-500g',
                'weight' => '500 جرام',
                'price' => 400.00,
                'description' => 'عسل المجرى الأبيض النادر عبوة نصف كيلو من متجر رِواء مقطوف من أعالي الجبال.',
            ],
            [
                'category' => 'aasl-almgr',
                'name' => 'عسل المجرى - ربع كيلو',
                'slug' => 'majra-250g',
                'weight' => '250 جرام',
                'price' => 200.00,
                'description' => 'عسل المجرى الأبيض النادر عبوة ربع كيلو من متجر رِواء لعشاق الأعسال النادرة والفاخرة.',
            ],

            // عسل الزهور
            [
                'category' => 'aasl-alzhor',
                'name' => 'عسل الزهور - 1 كيلو',
                'slug' => 'flowers-1kg',
                'weight' => '1 كيلو',
                'price' => 100.00,
                'description' => 'عسل زهور طبيعي من متجر رِواء مستخلص من رحيق الأزهار المتنوعة، مثالي للتحلية اليومية والوجبات الصحية.',
            ],
            [
                'category' => 'aasl-alzhor',
                'name' => 'عسل الزهور - نص كيلو',
                'slug' => 'flowers-500g',
                'weight' => '500 جرام',
                'price' => 50.00,
                'description' => 'عسل زهور طبيعي عبوة نصف كيلو من متجر رِواء بمذاق زهري لطيف ومحبب للجميع.',
            ],
            [
                'category' => 'aasl-alzhor',
                'name' => 'عسل الزهور - ربع كيلو',
                'slug' => 'flowers-250g',
                'weight' => '250 جرام',
                'price' => 25.00,
                'description' => 'عسل زهور طبيعي عبوة ربع كيلو من متجر رِواء بجودة ممتازة وسعر اقتصادي.',
            ],

            // حبوب اللقاح
            [
                'category' => 'hbob-allkah',
                'name' => 'حبوب اللقاح - ربع كيلو',
                'slug' => 'bee-pollen-250g',
                'weight' => '250 جرام',
                'price' => 50.00,
                'description' => 'حبوب لقاح طبيعية نقية من متجر رِواء غنية بالفيتامينات والبروتينات لدعم النشاط والمناعة.',
            ],

            // غذاء ملكات النحل
            [
                'category' => 'ghthaaa-mlkat-alnhl',
                'name' => 'غذاء ملكات النحل - 1 كيلو',
                'slug' => 'royal-jelly-1kg',
                'weight' => '1 كيلو',
                'price' => 300.00,
                'description' => 'غذاء ملكات النحل الطبيعي من متجر رِواء لدعم الحيوية والنشاط وتجديد الطاقة.',
            ],
            [
                'category' => 'ghthaaa-mlkat-alnhl',
                'name' => 'غذاء ملكات النحل - نص كيلو',
                'slug' => 'royal-jelly-500g',
                'weight' => '500 جرام',
                'price' => 150.00,
                'description' => 'غذاء ملكات النحل الطبيعي عبوة نصف كيلو من متجر رِواء بعناية فائقة للحفاظ على قيمته الغذائية.',
            ],
            [
                'category' => 'ghthaaa-mlkat-alnhl',
                'name' => 'غذاء ملكات النحل - ربع كيلو',
                'slug' => 'royal-jelly-250g',
                'weight' => '250 جرام',
                'price' => 75.00,
                'description' => 'غذاء ملكات النحل الطبيعي عبوة ربع كيلو من متجر رِواء مثالي للاستخدام اليومي المركز.',
            ],
        ];

        $offersBundles = [
            // Group A: Half-Kilo Pairs + Free Flowers Honey Gift
            ['slug' => 'bundle-half-sidr-samra-gift', 'name' => 'باقة نص سدر + نص سمرة + هدية عسل زهور', 'price' => 300.00, 'weight' => 'عرض الأنصاف + هدية'],
            ['slug' => 'bundle-half-sidr-talh-gift', 'name' => 'باقة نص سدر + نص طلح + هدية عسل زهور', 'price' => 320.00, 'weight' => 'عرض الأنصاف + هدية'],
            ['slug' => 'bundle-half-sidr-salam-gift', 'name' => 'باقة نص سدر + نص سلام + هدية عسل زهور', 'price' => 300.00, 'weight' => 'عرض الأنصاف + هدية'],
            ['slug' => 'bundle-half-sidr-dhayana-gift', 'name' => 'باقة نص سدر + نص ضهيانة + هدية عسل زهور', 'price' => 280.00, 'weight' => 'عرض الأنصاف + هدية'],

            // Group B: 1-Kilo Pairs + Free Flowers Honey Gift
            ['slug' => 'bundle-1kg-sidr-samra-gift', 'name' => 'باقة كيلو سدر + كيلو سمرة + هدية عسل زهور', 'price' => 500.00, 'weight' => 'عرض الكيلو + هدية'],
            ['slug' => 'bundle-1kg-sidr-talh-gift', 'name' => 'باقة كيلو سدر + كيلو طلح + هدية عسل زهور', 'price' => 600.00, 'weight' => 'عرض الكيلو + هدية'],
            ['slug' => 'bundle-1kg-sidr-salam-gift', 'name' => 'باقة كيلو سدر + كيلو سلام + هدية عسل زهور', 'price' => 550.00, 'weight' => 'عرض الكيلو + هدية'],
            ['slug' => 'bundle-1kg-sidr-dhayana-gift', 'name' => 'باقة كيلو سدر + كيلو ضهيانة + هدية عسل زهور', 'price' => 500.00, 'weight' => 'عرض الكيلو + هدية'],

            // Group C: Quarter-Kilo Pairs + Free Flowers Honey Gift
            ['slug' => 'bundle-quarter-sidr-samra-gift', 'name' => 'باقة ربع سدر + ربع سمرة + هدية عسل زهور', 'price' => 150.00, 'weight' => 'عرض الأرباع + هدية'],
            ['slug' => 'bundle-quarter-sidr-talh-gift', 'name' => 'باقة ربع سدر + ربع طلح + هدية عسل زهور', 'price' => 165.00, 'weight' => 'عرض الأرباع + هدية'],
            ['slug' => 'bundle-quarter-sidr-salam-gift', 'name' => 'باقة ربع سدر + ربع سلام + هدية عسل زهور', 'price' => 150.00, 'weight' => 'عرض الأرباع + هدية'],
            ['slug' => 'bundle-quarter-sidr-dhayana-gift', 'name' => 'باقة ربع سدر + ربع ضهيانة + هدية عسل زهور', 'price' => 150.00, 'weight' => 'عرض الأرباع + هدية'],

            // Group D: Triple Half-Kilo Bundles
            ['slug' => 'bundle-triple-half-talh-samra-salam', 'name' => 'باقة نص طلح + نص سمرة + نص سلام', 'price' => 400.00, 'weight' => 'باقة الأنصاف الثلاثية'],
            ['slug' => 'bundle-triple-half-sidr-talh-samra', 'name' => 'باقة نص سدر + نص طلح + نص سمرة', 'price' => 400.00, 'weight' => 'باقة الأنصاف الثلاثية'],
            ['slug' => 'bundle-triple-half-sidr-salam-samra', 'name' => 'باقة نص سدر + نص سلام + نص سمرة', 'price' => 400.00, 'weight' => 'باقة الأنصاف الثلاثية'],
            ['slug' => 'bundle-triple-half-sidr-dhayana-samra', 'name' => 'باقة نص سدر + نص ضهيانة + نص سمرة', 'price' => 400.00, 'weight' => 'باقة الأنصاف الثلاثية'],

            // Group E: Triple 1-Kilo Bundles
            ['slug' => 'bundle-triple-1kg-talh-samra-salam', 'name' => 'باقة كيلو طلح + كيلو سمرة + كيلو سلام', 'price' => 700.00, 'weight' => 'باقة الكيلو الثلاثية'],
            ['slug' => 'bundle-triple-1kg-sidr-talh-samra', 'name' => 'باقة كيلو سدر + كيلو طلح + كيلو سمرة', 'price' => 750.00, 'weight' => 'باقة الكيلو الثلاثية'],
            ['slug' => 'bundle-triple-1kg-sidr-salam-samra', 'name' => 'باقة كيلو سدر + كيلو سلام + كيلو سمرة', 'price' => 700.00, 'weight' => 'باقة الكيلو الثلاثية'],
            ['slug' => 'bundle-triple-1kg-sidr-dhayana-samra', 'name' => 'باقة كيلو سدر + كيلو ضهيانة + كيلو سمرة', 'price' => 700.00, 'weight' => 'باقة الكيلو الثلاثية'],
        ];

        foreach ($individualProducts as $item) {
            Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'sale_price' => null,
                    'weight' => $item['weight'],
                    'stock' => 50,
                    'is_active' => true,
                ]
            );
        }

        foreach ($offersBundles as $bundle) {
            Product::updateOrCreate(
                ['slug' => $bundle['slug']],
                [
                    'category_id' => $categories['offers']->id,
                    'name' => $bundle['name'],
                    'description' => "عرض مميز من متجر رِواء: {$bundle['name']} — جودة طبيعية مضمونة 100% بسعر باقة مخفض.",
                    'price' => $bundle['price'],
                    'sale_price' => null,
                    'weight' => $bundle['weight'],
                    'stock' => 50,
                    'is_active' => true,
                ]
            );
        }

        app(CatalogService::class)->clearCache();
    }
}
