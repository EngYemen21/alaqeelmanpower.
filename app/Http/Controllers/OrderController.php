<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Cv;
use App\Models\RecruitmentOrder;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', function (string $attribute, mixed $value, \Closure $fail) {
                $digits = preg_replace('/[^0-9]/', '', (string) $value);
                if (! preg_match('/^(05\d{8}|9665\d{8})$/', $digits)) {
                    $fail('فضلاً أدخل رقم جوال سعودي صحيح (مثال: 05xxxxxxxx).');
                }
            }],
            'service' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'cv_ref' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'source' => ['nullable', 'string', 'in:home,contact,cv,offer'],
        ], [
            'name.required' => 'فضلاً أدخل الاسم الكريم.',
            'phone.required' => 'فضلاً أدخل رقم الجوال.',
        ]);

        $serviceModel = ! empty($validated['service'])
            ? Service::where('title', $validated['service'])->first()
            : null;

        $countryModel = ! empty($validated['country'])
            ? Country::where('name', $validated['country'])->first()
            : null;

        $cvModel = ! empty($validated['cv_ref'])
            ? Cv::where('ref_code', $validated['cv_ref'])->first()
            : null;

        $order = RecruitmentOrder::create([
            'customer_name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'service_id' => $serviceModel?->id,
            'service_name' => $validated['service'] ?? null,
            'country_id' => $countryModel?->id,
            'country_name' => $validated['country'] ?? null,
            'cv_id' => $cvModel?->id,
            'notes' => $validated['notes'] ?? null,
            'source' => $validated['source'] ?? 'home',
            'status' => RecruitmentOrder::STATUS_NEW,
        ]);

        $waNumber = preg_replace('/[^0-9]/', '', (string) SiteSetting::getValue('whatsapp_number', '966920015350'));
        $lines = [
            'السلام عليكم، أرغب بطلب استقدام:',
            'رقم الطلب: #' . $order->id,
            'الاسم: ' . $order->customer_name,
            'الجوال: ' . $order->phone,
        ];
        if ($order->service_name) {
            $lines[] = 'الخدمة: ' . $order->service_name;
        }
        if ($order->country_name) {
            $lines[] = 'الدولة: ' . $order->country_name;
        }
        if ($order->notes) {
            $lines[] = 'ملاحظات: ' . $order->notes;
        }

        $whatsappUrl = 'https://api.whatsapp.com/send?phone=' . $waNumber . '&text=' . rawurlencode(implode("\n", $lines));

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'order_id' => $order->id,
                'message' => 'تم استلام طلبك بنجاح! جاري تحويلك إلى واتساب لإكمال التفاصيل.',
                'whatsapp_url' => $whatsappUrl,
            ], 201);
        }

        return back()->with('order_success', 'تم استلام طلبك بنجاح برقم #' . $order->id)->with('whatsapp_url', $whatsappUrl);
    }
}
