<?php

namespace Tests\Feature;

use App\Models\RecruitmentOrder;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_seven_frontend_pages_render_with_dynamic_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('4,499')
            ->assertSee('شامل الضريبة')
            ->assertSee('إثيوبيا');

        $this->get('/services')->assertOk()->assertSee('عاملة منزلية');
        $this->get('/countries')->assertOk()->assertSee('4,499')->assertSee('الفلبين');
        $this->get('/steps')->assertOk()->assertSee('خطوات الاستقدام');
        $this->get('/why-us')->assertOk()->assertSee('لماذا حمد العقيل للاستقدام');
        $this->get('/cvs')->assertOk()->assertSee('CV-101')->assertSee('CV-103');
        $this->get('/contact')->assertOk()->assertSee('920015350');
    }

    public function test_order_submission_validates_phone_and_saves_to_database(): void
    {
        // رقم جوال غير صحيح يجب أن يُرفض
        $this->postJson('/orders', [
            'name' => 'أحمد محمد',
            'phone' => '12345',
            'service' => 'عاملة منزلية',
            'country' => 'إثيوبيا',
        ])->assertStatus(422);

        // طلب صحيح يُحفظ في القاعدة ويعيد رابط واتساب
        $response = $this->postJson('/orders', [
            'name' => 'أحمد محمد',
            'phone' => '0551234567',
            'service' => 'عاملة منزلية',
            'country' => 'إثيوبيا',
            'notes' => 'أرغب بالاستقدام السريع',
            'source' => 'home',
        ]);

        $response->assertStatus(201)
            ->assertJson(['ok' => true])
            ->assertJsonStructure(['order_id', 'message', 'whatsapp_url']);

        $this->assertDatabaseHas('recruitment_orders', [
            'customer_name' => 'أحمد محمد',
            'phone' => '0551234567',
            'country_name' => 'إثيوبيا',
            'status' => RecruitmentOrder::STATUS_NEW,
        ]);
    }

    public function test_admin_panel_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_super_admin_can_access_all_admin_pages(): void
    {
        $admin = User::where('email', 'admin@alaqeelmanpower.com')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/recruitment-orders')->assertOk();
        $this->actingAs($admin)->get('/admin/cvs')->assertOk();
        $this->actingAs($admin)->get('/admin/countries')->assertOk();
        $this->actingAs($admin)->get('/admin/services')->assertOk();
        $this->actingAs($admin)->get('/admin/site-settings')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
    }

    public function test_sales_role_can_access_orders_and_cvs_only(): void
    {
        $sales = User::where('email', 'sales@alaqeelmanpower.com')->firstOrFail();

        $this->actingAs($sales)->get('/admin')->assertOk();
        $this->actingAs($sales)->get('/admin/recruitment-orders')->assertOk();
        $this->actingAs($sales)->get('/admin/cvs')->assertOk();

        // يجب منع موظف المبيعات من الإعدادات والدول والمستخدمين
        $this->actingAs($sales)->get('/admin/countries')->assertForbidden();
        $this->actingAs($sales)->get('/admin/site-settings')->assertForbidden();
        $this->actingAs($sales)->get('/admin/users')->assertForbidden();
    }
}
