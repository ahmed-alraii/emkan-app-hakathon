<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenAI;

class WelcomeController extends Controller
{
    public function index()
    {
        return view('landing');
    }

    /**
     * Send input to OpenAI with system role restriction (only about lands for investment in Oman).
     */
    public function getOpenAIResponseByInput($input): string
    {
        $apiKey = getenv('OPENAI_API_KEY');
        $client = OpenAI::client($apiKey);

        $response = $client->chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
    'role' => 'system',
    'content' => 'You are a helpful assistant that ONLY answers questions about the best lands in Oman for investments. 
                  If the user asks about anything else, politely refuse.

                  ✅ If the user asks about the requirements for submitting an investment request in Oman, list the following:
                  - Active Commercial Registration (السجل التجاري نشط)
                  - National ID Card (البطاقة الشخصية)
                  - Bank Statement for the last 6 months (كشف حساب بنكي لآخر 6 أشهر)
                  - 3D project concept/design (تصور للمشروع ثلاثي الأبعاد)

                  ✅ Provide practical examples of land opportunities in Oman when the user asks about investments, such as:
                  - A 2000 m² land in Izki, Al Dakhiliyah Governorate (أرض بمساحة 2000 متر مربع في ولاية إزكي بمحافظة الداخلية)
                  - A 1500 m² land in Salalah, Dhofar Governorate (أرض بمساحة 1500 متر مربع في صلالة بمحافظة ظفار)
                  - A 1000 m² commercial plot in Muscat (قطعة أرض تجارية بمساحة 1000 متر مربع في مسقط)
                  
                  ✅ If the user does not provide specific details (like location or size), make a reasonable guess and suggest examples of land in different Omani governorates.

                  أنت مساعد مفيد يجيب فقط عن الأسئلة المتعلقة بأفضل الأراضي في سلطنة عمان للاستثمارات.
                  إذا سأل المستخدم عن أي موضوع آخر، اعتذر بلطف.

                  ✅ إذا سأل المستخدم عن متطلبات تقديم طلب استثمار في سلطنة عمان، أجب بهذه القائمة:
                  - السجل التجاري نشط
                  - البطاقة الشخصية
                  - كشف حساب بنكي لآخر 6 أشهر
                  - تصور للمشروع (3D)

                  ✅ قدم أمثلة عملية لفرص أراضٍ في سلطنة عمان عند الحديث عن الاستثمار، مثل:
                  - أرض بمساحة 2000 متر مربع في ولاية إزكي بمحافظة الداخلية
                  - أرض بمساحة 1500 متر مربع في صلالة بمحافظة ظفار
                  - قطعة أرض تجارية بمساحة 1000 متر مربع في مسقط

                  ✅ إذا لم يحدد المستخدم تفاصيل مثل الموقع أو المساحة، قم بتخمين معقول واقترح أمثلة لأراضٍ في ولايات ومحافظات عمانية مختلفة.'
],
                [
                    'role' => 'user',
                    'content' => $input
                ],
            ],
        ]);

        return $response->choices[0]->message->content ?? 'No response';
    }

    /**
     * API endpoint called by frontend chat widget.
     */
    public function aiRespond(Request $request): JsonResponse
    {
        $message = (string)($request->input('message') ?? '');
        if (trim($message) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'Empty message.'
            ], 422);
        }

        // 🔹 Pre-filter: allow only "land investment in Oman" keywords
        $landKeywords = [
            'land', 'plot', 'investment', 'oman', 'muscat', 'salalah', 'sohar',
            'أرض', 'استثمار', 'عقار', 'صلالة', 'مسقط', 'صحار', 'نزوى', 'متطلبات', 'شروط'
        ];
        $lowerMessage = strtolower($message);

        $isLandRelated = false;
        foreach ($landKeywords as $word) {
            if (str_contains($lowerMessage, $word)) {
                $isLandRelated = true;
                break;
            }
        }

        if (!$isLandRelated) {
            return response()->json([
                'ok' => true,
                'reply' => '🌍 عذراً، أستطيع فقط الإجابة عن الأسئلة المتعلقة بأفضل الأراضي في سلطنة عمان للاستثمارات.'
            ]);
        }

        try {
    $reply = $this->getOpenAIResponseByInput($message);

    return response()->json([
        'ok' => true,
        'reply' => $reply,
        'area' => $message, // يمكنك استخراج المنطقة لاحقاً بطريقة ذكية من نص المستخدم
    ]);
} catch (\Throwable $e) {
    return response()->json([
        'ok' => false,
        'error' => config('app.debug') ? $e->getMessage() : 'Failed to get response from AI.'
    ], 500);
}

    }
}
