<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Cv;
use App\Models\HeroSlide;
use App\Models\Partner;
use App\Models\RecruitmentStep;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WhyUsItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. حسابات لوحة التحكم (مدير عام + موظف مبيعات)
        User::updateOrCreate(
            ['email' => 'admin@alaqeelmanpower.com'],
            [
                'name' => 'مدير مكتب حمد العقيل',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('Admin@12345'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'sales@alaqeelmanpower.com'],
            [
                'name' => 'موظف المبيعات',
                'role' => User::ROLE_SALES,
                'password' => Hash::make('Sales@12345'),
            ]
        );

        // 2. إعدادات الموقع العامة
        $settings = [
            'site_name' => ['مكتب حمد عبدالله العقيل للاستقدام', 'general'],
            'site_short_name' => ['مكتب حمد العقيل للاستقدام', 'general'],
            'logo_path' => ['images/logo.png', 'general'],
            'topbar_badge' => ['مكتب معتمد لدى منصة مساند', 'general'],
            'footer_about' => ['مكتب حمد عبدالله العقيل للاستقدام — حلول منظمة لاستقدام العمالة المنزلية بخطوات واضحة ومتابعة مستمرة، خدمتكم أولويتنا.', 'general'],
            'hero_title_line1' => ['استقدام أسهل…', 'hero'],
            'hero_title_line2' => ['وراحة أكثر لبيتك', 'hero'],
            'hero_subtitle' => ['حلول منظمة لاستقدام العمالة المنزلية بخطوات واضحة، متابعة مستمرة، وتجربة أكثر راحة — من أول تواصل حتى وصول العاملة إلى منزلك.', 'hero'],
            'show_offers_section' => ['0', 'general'],
            'unified_phone' => ['920015350', 'contact'],
            'whatsapp_number' => ['966920015350', 'contact'],
            'email' => ['alaqeel.manpower@gmail.com', 'contact'],
            'address' => ['الرياض - الياسمين - طريق أنس بن مالك', 'contact'],
            'working_hours' => ['السبت–الخميس 9ص – 9م', 'contact'],
            'social_x' => ['https://x.com', 'social'],
            'social_instagram' => ['https://instagram.com', 'social'],
            'social_snapchat' => ['https://snapchat.com', 'social'],
            'social_tiktok' => ['https://tiktok.com', 'social'],
        ];

        foreach ($settings as $key => [$value, $group]) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group]
            );
        }
        SiteSetting::clearCache();

        // 3. الدول والأسعار
        $countriesData = [
            [
                'name' => 'أوغندا',
                'slug' => 'uganda',
                'flag_path' => 'images/flags/ug.png',
                'badge_text' => 'وصول أسرع',
                'price' => 5499,
                'is_tax_inclusive' => true,
                'short_note' => 'عاملات منزليات بخبرة جيدة وتكلفة اقتصادية.',
                'arrival_duration' => '30–60 يوماً',
                'features' => ['مدة وصول تقريبية: 30–60 يوماً', 'التعاقد عبر منصة مساند', 'متابعة مستمرة حتى الوصول'],
                'is_summer_offer' => true,
                'offer_price' => 5499,
                'sort_order' => 1,
            ],
            [
                'name' => 'كينيا',
                'slug' => 'kenya',
                'flag_path' => 'images/flags/ke.png',
                'badge_text' => 'متاح الآن',
                'price' => 5799,
                'is_tax_inclusive' => true,
                'short_note' => 'إجادة للإنجليزية وخبرة في أعمال المنزل.',
                'arrival_duration' => '30–60 يوماً',
                'features' => ['مدة وصول تقريبية: 30–60 يوماً', 'التعاقد عبر منصة مساند', 'متابعة مستمرة حتى الوصول'],
                'is_summer_offer' => true,
                'offer_price' => 5799,
                'sort_order' => 2,
            ],
            [
                'name' => 'إثيوبيا',
                'slug' => 'ethiopia',
                'flag_path' => 'images/flags/et.png',
                'badge_text' => 'متاح الآن',
                'price' => 4499,
                'is_tax_inclusive' => true,
                'short_note' => 'خيار اقتصادي مع سرعة في إنهاء الإجراءات.',
                'arrival_duration' => '30–50 يوماً',
                'features' => ['مدة وصول تقريبية: 30–50 يوماً', 'التعاقد عبر منصة مساند', 'متابعة مستمرة حتى الوصول'],
                'is_summer_offer' => true,
                'offer_price' => 4499,
                'sort_order' => 3,
            ],
            [
                'name' => 'الفلبين',
                'slug' => 'philippines',
                'flag_path' => 'images/flags/ph.png',
                'badge_text' => 'الأكثر طلباً',
                'price' => 15299,
                'is_tax_inclusive' => true,
                'short_note' => 'خبرة عالية في الرعاية والتنظيم والطبخ.',
                'arrival_duration' => '60–90 يوماً',
                'features' => ['مدة وصول تقريبية: 60–90 يوماً', 'التعاقد عبر منصة مساند', 'متابعة مستمرة حتى الوصول'],
                'is_summer_offer' => true,
                'offer_price' => 15299,
                'sort_order' => 4,
            ],
            [
                'name' => 'بنغلاديش',
                'slug' => 'bangladesh',
                'flag_path' => 'images/flags/bd.png',
                'badge_text' => 'متاح الآن',
                'price' => 7299,
                'is_tax_inclusive' => true,
                'short_note' => 'مناسب للسائقين والعمالة المساندة.',
                'arrival_duration' => '45–75 يوماً',
                'features' => ['مدة وصول تقريبية: 45–75 يوماً', 'التعاقد عبر منصة مساند', 'متابعة مستمرة حتى الوصول'],
                'is_summer_offer' => true,
                'offer_price' => 7299,
                'sort_order' => 5,
            ],
        ];

        $countries = [];
        foreach ($countriesData as $item) {
            $countries[$item['name']] = Country::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        // 4. الخدمات
        $servicesData = [
            [
                'title' => 'عاملة منزلية',
                'short_description' => 'استقدام عاملات منزليات مدرّبات على أعمال المنزل والترتيب والنظافة.',
                'full_description' => 'عاملات منزليات مدرّبات على أعمال المنزل والترتيب والنظافة والغسيل والكي — بخبرة تناسب روتين الأسرة اليومي.',
                'icon_key' => 'home',
                'show_on_home' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'سائق خاص',
                'short_description' => 'سائقون بخبرة قيادة موثوقة لتنقلات الأسرة اليومية بأمان والتزام.',
                'full_description' => 'سائقون بخبرة قيادة موثوقة ورخص سارية لتنقلات الأسرة اليومية بأمان والتزام بالمواعيد ومعرفة بالطرق.',
                'icon_key' => 'driver',
                'show_on_home' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'طباخ / طباخة',
                'short_description' => 'مهارات طبخ متنوعة تناسب ذوق العائلة ومناسباتها.',
                'full_description' => 'مهارات طبخ متنوعة تشمل المطبخ الخليجي والعالمي — تناسب ذوق العائلة ومناسباتها بلمسة ضيافة.',
                'icon_key' => 'cook',
                'show_on_home' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'رعاية كبار السن',
                'short_description' => 'عاملات بخبرة في الرعاية المنزلية والاهتمام بكبار السن والمرضى.',
                'full_description' => 'عاملات بخبرة في الرعاية المنزلية والاهتمام بكبار السن والمرضى — صبر واهتمام وترتيب للأدوية والمواعيد.',
                'icon_key' => 'elderly',
                'show_on_home' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'رعاية أطفال',
                'short_description' => 'جليسات بخبرة في رعاية الرضّع والأطفال والأنشطة اليومية.',
                'full_description' => 'جليسات بخبرة في رعاية الرضّع والأطفال والأنشطة اليومية — باهتمام وصبر يمنح راحة البال للوالدين.',
                'icon_key' => 'childcare',
                'show_on_home' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'عمالة مساندة',
                'short_description' => 'حلول للعمالة المساندة بتعاقد موثّق عبر منصة مساند.',
                'full_description' => 'حلول للعمالة المساندة وفق احتياج المنزل — بتعاقد موثّق عبر منصة مساند وإشراف وزارة الموارد البشرية.',
                'icon_key' => 'support',
                'show_on_home' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($servicesData as $service) {
            Service::updateOrCreate(['title' => $service['title']], $service);
        }

        // 5. السير الذاتية
        $cvsData = [
            [
                'ref_code' => 'CV-101',
                'name' => 'جوزفين م.',
                'country' => 'أوغندا',
                'role' => 'عاملة منزلية',
                'age' => 28,
                'religion' => 'مسلمة',
                'marital_status' => 'عزباء',
                'experience' => 'سنتان (الخليج)',
                'languages' => 'إنجليزية · عربية بسيطة',
                'skills' => ['تنظيف', 'غسيل وكي', 'ترتيب المنزل'],
                'sort_order' => 1,
            ],
            [
                'ref_code' => 'CV-102',
                'name' => 'مريم ك.',
                'country' => 'كينيا',
                'role' => 'عاملة منزلية',
                'age' => 32,
                'religion' => 'مسلمة',
                'marital_status' => 'متزوجة',
                'experience' => '4 سنوات (السعودية)',
                'languages' => 'إنجليزية جيدة',
                'skills' => ['طبخ', 'تنظيف', 'رعاية أطفال'],
                'sort_order' => 2,
            ],
            [
                'ref_code' => 'CV-103',
                'name' => 'حياة ت.',
                'country' => 'إثيوبيا',
                'role' => 'عاملة منزلية',
                'age' => 26,
                'religion' => 'مسلمة',
                'marital_status' => 'عزباء',
                'experience' => 'سنة (الخليج)',
                'languages' => 'عربية بسيطة',
                'skills' => ['تنظيف', 'غسيل وكي'],
                'sort_order' => 3,
            ],
            [
                'ref_code' => 'CV-104',
                'name' => 'أنجيلا ر.',
                'country' => 'الفلبين',
                'role' => 'عاملة منزلية',
                'age' => 35,
                'religion' => 'مسيحية',
                'marital_status' => 'متزوجة',
                'experience' => '6 سنوات (السعودية والإمارات)',
                'languages' => 'إنجليزية ممتازة',
                'skills' => ['طبخ عالمي', 'رعاية أطفال', 'تنظيم المنزل'],
                'sort_order' => 4,
            ],
            [
                'ref_code' => 'CV-106',
                'name' => 'محمد ر.',
                'country' => 'بنغلاديش',
                'role' => 'سائق خاص',
                'age' => 34,
                'religion' => 'مسلم',
                'marital_status' => 'متزوج',
                'experience' => '5 سنوات (السعودية)',
                'languages' => 'عربية جيدة · إنجليزية',
                'skills' => ['رخصة سعودية', 'معرفة بالطرق', 'التزام بالمواعيد'],
                'sort_order' => 5,
            ],
            [
                'ref_code' => 'CV-107',
                'name' => 'روز ن.',
                'country' => 'كينيا',
                'role' => 'رعاية كبار السن',
                'age' => 38,
                'religion' => 'مسيحية',
                'marital_status' => 'متزوجة',
                'experience' => '5 سنوات (رعاية منزلية)',
                'languages' => 'إنجليزية ممتازة',
                'skills' => ['رعاية مرضى', 'إسعافات أولية', 'صبر واهتمام'],
                'sort_order' => 6,
            ],
            [
                'ref_code' => 'CV-108',
                'name' => 'غريس أ.',
                'country' => 'أوغندا',
                'role' => 'رعاية أطفال',
                'age' => 30,
                'religion' => 'مسلمة',
                'marital_status' => 'عزباء',
                'experience' => '3 سنوات (الخليج)',
                'languages' => 'إنجليزية جيدة',
                'skills' => ['رعاية رضّع', 'أنشطة أطفال', 'طبخ بسيط'],
                'sort_order' => 7,
            ],
            [
                'ref_code' => 'CV-109',
                'name' => 'ليزا د.',
                'country' => 'الفلبين',
                'role' => 'رعاية كبار السن',
                'age' => 33,
                'religion' => 'مسيحية',
                'marital_status' => 'عزباء',
                'experience' => '4 سنوات (تمريض منزلي)',
                'languages' => 'إنجليزية ممتازة',
                'skills' => ['خلفية تمريض', 'رعاية مرضى', 'ترتيب أدوية'],
                'sort_order' => 8,
            ],
        ];

        foreach ($cvsData as $cv) {
            $countryName = $cv['country'];
            unset($cv['country']);
            $cv['country_id'] = $countries[$countryName]->id;
            Cv::updateOrCreate(['ref_code' => $cv['ref_code']], $cv);
        }

        // 6. سلايدر الهيرو
        $slides = [
            ['image_path' => 'images/promo-childcare.jpeg', 'alt_text' => 'استمتعي مع أطفالك وشغل البيت علينا', 'sort_order' => 1],
            ['image_path' => 'images/promo-elderly.jpeg', 'alt_text' => 'رعاية كبار السن — عناية واهتمام على مدار الساعة', 'sort_order' => 2],
            ['image_path' => 'images/promo-summer.jpeg', 'alt_text' => 'عرض الصيف — عاملات منزلية بأسعار تنافسية', 'sort_order' => 3],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(['image_path' => $slide['image_path']], $slide);
        }

        // 7. آراء العملاء
        $testimonials = [
            ['client_name' => 'أبو عبدالله', 'city' => 'الرياض', 'rating' => 5, 'content' => 'تعامل راقٍ ومتابعة مستمرة من أول يوم. وصلت العاملة في الوقت المحدد والإجراءات كانت واضحة تماماً.', 'sort_order' => 1],
            ['client_name' => 'أم فيصل', 'city' => 'جدة', 'rating' => 5, 'content' => 'ساعدوني في اختيار الدولة المناسبة لاحتياج البيت، وكانوا يردون على استفساراتي في كل مرحلة.', 'sort_order' => 2],
            ['client_name' => 'أبو سلطان', 'city' => 'الدمام', 'rating' => 5, 'content' => 'أفضل ما في التجربة الوضوح — سعر معروف من البداية وتحديثات مستمرة عن حالة الطلب.', 'sort_order' => 3],
            ['client_name' => 'أم محمد', 'city' => 'الرياض', 'rating' => 5, 'content' => 'خدمة احترافية من أول اتصال وحتى وصول العاملة. فريق متعاون ويرد بسرعة على كل الاستفسارات.', 'sort_order' => 4],
            ['client_name' => 'خالد العتيبي', 'city' => 'الخبر', 'rating' => 5, 'content' => 'استقدمت عاملة من الفلبين والتجربة كانت ممتازة. الإجراءات انتهت في الوقت المتوقع بدون أي مفاجآت.', 'sort_order' => 5],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['client_name' => $t['client_name'], 'city' => $t['city']], $t);
        }

        // 8. شركاء النجاح
        $partners = [
            ['name' => 'منصة مساند', 'logo_path' => 'images/partners/m.svg', 'sort_order' => 1],
            ['name' => 'وزارة العمل والتنمية الاجتماعية', 'logo_path' => 'images/partners/mol.svg', 'sort_order' => 2],
            ['name' => 'وزارة الخارجية', 'logo_path' => 'images/partners/gov.svg', 'sort_order' => 3],
            ['name' => 'أبشر', 'logo_path' => 'images/partners/A.svg', 'sort_order' => 4],
        ];

        foreach ($partners as $p) {
            Partner::updateOrCreate(['name' => $p['name']], $p);
        }

        // 9. خطوات الاستقدام
        $steps = [
            [
                'title' => 'التواصل والاستشارة الأولية',
                'description' => 'تواصل معنا اليوم واستفسر عن حلول استقدام العمالة المنزلية المناسبة لاحتياجك — استشارة أولية مجانية نفهم فيها طبيعة الأسرة وروتين المنزل اليومي.',
                'duration_badge' => 'المدة: خلال يوم عمل واحد',
                'show_on_home' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'تحديد المتطلبات واختيار العاملة',
                'description' => 'نساعدك في اختيار الدولة والمواصفات المناسبة، ونعرض عليك سيراً ذاتية مرشحة تناسب طبيعة الأسرة — لكل منزل احتياجه الخاص.',
                'duration_badge' => 'المدة: 1–3 أيام',
                'show_on_home' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'التعاقد عبر منصة مساند',
                'description' => 'ننجز التعاقد والإجراءات الرسمية عبر منصة مساند بوضوح وتنظيم — عقد موثق يحفظ حقوقك بإشراف وزارة الموارد البشرية.',
                'duration_badge' => 'المدة: 1–2 يوم',
                'show_on_home' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'إجراءات السفر والتأشيرة',
                'description' => 'نتابع الفحص الطبي، التأشيرة، وحجز التذاكر في بلد العاملة — مع تحديثات مستمرة عن حالة الطلب في كل مرحلة.',
                'duration_badge' => 'المدة: حسب الدولة (30–90 يوماً)',
                'show_on_home' => false,
                'sort_order' => 4,
            ],
            [
                'title' => 'الوصول والمتابعة المستمرة',
                'description' => 'الدعم لا يتوقف بعد تقديم الطلب — نبقى على تواصل للرد على الاستفسارات وتوضيح الحالة، حتى بعد وصول العاملة إلى منزلك.',
                'duration_badge' => 'متابعة دائمة',
                'show_on_home' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($steps as $step) {
            RecruitmentStep::updateOrCreate(['title' => $step['title']], $step);
        }

        // 10. مميزات لماذا نحن
        $whyUsItems = [
            [
                'title' => 'خطوات واضحة',
                'short_description' => 'إجراءات منظمة تعرف فيها ماذا يحدث في كل مرحلة.',
                'full_description' => 'إجراءات منظمة تعرف فيها ماذا يحدث في كل مرحلة — بدون غموض أو مفاجآت.',
                'icon_class' => 'icon-diamond',
                'show_on_home' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'متابعة مستمرة',
                'short_description' => 'تحديثات دورية عن حالة الطلب حتى الوصول.',
                'full_description' => 'تحديثات دورية عن حالة الطلب — من التعاقد حتى وصول العاملة إلى منزلك.',
                'icon_class' => 'icon-circle',
                'show_on_home' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'تواصل مهني',
                'short_description' => 'ردود واضحة وقنوات تواصل سهلة طوال الرحلة.',
                'full_description' => 'ردود واضحة وقنوات تواصل سهلة — نبقى على تواصل للرد على الاستفسارات في كل مرحلة.',
                'icon_class' => 'icon-square',
                'show_on_home' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'مرونة أكبر',
                'short_description' => 'خيارات مناسبة تراعي احتياج كل منزل وميزانيته.',
                'full_description' => 'خيارات مناسبة تراعي احتياج كل منزل وميزانيته — أكثر من دولة وأكثر من باقة.',
                'icon_class' => 'icon-dots',
                'show_on_home' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'اعتماد رسمي',
                'short_description' => 'مكتب معتمد لدى منصة مساند وبترخيص وزارة الموارد البشرية.',
                'full_description' => 'مكتب معتمد لدى منصة مساند وبترخيص وزارة الموارد البشرية والتنمية الاجتماعية.',
                'icon_class' => 'icon-diamond-r',
                'show_on_home' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'أسعار واضحة',
                'short_description' => 'سعر معروف من البداية يشمل الإجراءات الأساسية بدون رسوم مخفية.',
                'full_description' => 'سعر معروف من البداية يشمل الإجراءات الأساسية — بدون رسوم مخفية.',
                'icon_class' => 'icon-diamond-o',
                'show_on_home' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($whyUsItems as $item) {
            WhyUsItem::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}
