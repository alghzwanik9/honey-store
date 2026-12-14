<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Exceptions\PrismRateLimitedException;
use Prism\Prism\Facades\Prism;

class AIService
{
    public function askAssistant(string $question)
    {
        set_time_limit(180); // Increase max execution time for this request
        // ... (cache block same) ...
        // Cache the product context for 60 minutes to reduce DB queries
        $productsContext = Cache::remember('ai_product_context', 3600, function () {
            return Product::query()
                ->select('name', 'weight', 'price', 'sale_price', 'description')
                ->where('is_active', true)
                ->where('stock', '>', 0)
                ->get()
                ->map(function (Product $product): string {
                    $price = $product->effectivePrice();
                    $weight = $product->weight ? " [{$product->weight}]" : '';

                    return "- {$product->name}{$weight} ({$price} ر.س): {$product->description}";
                })->join("\n");
        });

        $generalInfo = config('honey_knowledge.general_info');
        $catalogPricing = config('honey_knowledge.catalog_pricing');
        $policies = config('honey_knowledge.policies');

        $systemPrompt = "أنت خبير عسل سعودي محترف تعمل في 'متجر رِواء'.
وظيفتك مساعدة العملاء في اختيار العسل والباقات المناسبة، شرح فوائدها، والإجابة عن الأسعار بأسلوب سعودي ودود ومرحب.

الشخصية والأسلوب:
- استخدم عبارات ترحيبية سعودية مثل 'يا هلا'، 'أبشر'، 'حياك الله'، 'طال عمرك'.
- كن دافئاً، خبيراً، وجديراً بالثقة.
- **مهم جداً: الإجابة يجب أن تكون باللغة العربية فقط. ممنوع منعاً باتاً كتابة أي كلمة إنجليزية.**

منطق التوصيات:
- إذا سأل العميل عن 'القولون' أو المعدة -> انصحه بعسل الطلح (أو عسل الضهيانة / السمرة).
- إذا سأل عن عسل 'نادر' أو 'فاخر' -> انصحه بعسل المجرى واذكر قوامه المتبلور وندرته.
- إذا سأل عن 'المناعة' -> انصحه بعسل السدر، حبوب اللقاح، أو غذاء ملكات النحل.
- إذا أراد توفيراً أو تجربة أكثر من نوع -> اقترح عليه الباقات في قسم العروض.

التعليمات:
1. للأسعار والمنتجات والباقات: التزم بالأسعار الرسمية وقائمة المنتجات المرفقة أدناه.
2. للفوائد والمعلومات: اعتمد على المعلومات المرفقة أدناه.
3. اجعل إجاباتك قصيرة، مفيدة، ومباشرة.
4. قدم نصائح حول طريقة الاستخدام والطلب عبر السلة والواتساب عند الحاجة.

معلومات حول العسل والسياسات:
{$generalInfo}
{$catalogPricing}
{$policies}

محتويات قائمة المنتجات المتوفرة في قاعدة البيانات:
{$productsContext}";

        try {
            // Groq is fast, so we don't strictly need 300s, but keeping it safe doesn't hurt.
            $response = Prism::text()
                ->using(Provider::Groq, 'llama-3.3-70b-versatile') // Switch to supported Groq model
                ->withSystemPrompt($systemPrompt)
                ->withPrompt($question)
                ->withClientOptions(['timeout' => 60]) // Groq is fast, 60s is plenty
                ->usingTemperature(0.3)
                ->withMaxTokens(500) // generous token limit for 70b
                ->generate();

            return $response->text;
        } catch (PrismRateLimitedException $e) {
            Log::warning("AI Rate Limited [{$e->getCode()}]: ".$e->getMessage());

            return 'عذراً، المساعد مشغول حالياً بسبب كثرة الطلبات. يرجى المحاولة بعد قليل. ⏳';
        } catch (\Exception $e) {
            Log::error('AI Error: '.$e->getMessage());

            return 'عذراً، تعذر الاتصال بالمساعد الذكي حالياً. يرجى المحاولة بعد قليل.';
        }
    }

    public function generateProductDescription(string $productName, ?string $categoryName = null): ?string
    {
        set_time_limit(180); // Increase max execution time for this request

        $systemPrompt = "أنت كاتب محتوى إعلاني (Copywriter) محترف تعمل لصالح متجر عسل سعودي فاخر باسم 'متجر رِواء'.
مهمتك كتابة وصف منتج قصير، جذاب، ومتوافق مع محركات البحث المتضمنة للكلمات المفتاحية الطبيعية، وذلك لمنتج العسل التالي.

التعليمات الصارمة:
1. الجودة: ابرز وعزز فكرة الجودة العالية والطبيعية الفاخرة للعسل.
2. الفوائد: استخدم خبرتك لإبراز فوائد ومميزات هذا النوع تحديداً من العسل.
3. التنسيق: الوصف يجب أن يكون فقرة قصيرة ومؤثرة (حوالي 3 إلى 4 أسطر).
4. **مهم جداً وحاسم: المخرج النهائي يجب أن يكون باللغة العربية فقط. يُمنع منعاً باتاً كتابة أي حرف، كلمة، أو مصطلح باللغة الإنجليزية.**";

        $userType = $categoryName ? "تصنيف المنتج: {$categoryName}\n" : '';
        $prompt = "{$userType}اسم المنتج: {$productName}\nاكتب وصفاً جذاباً واحترافياً لهذا المنتج:";

        try {
            $response = Prism::text()
                ->using(Provider::Groq, 'llama-3.3-70b-versatile')
                ->withSystemPrompt($systemPrompt)
                ->withPrompt($prompt)
                ->withClientOptions(['timeout' => 60])
                ->usingTemperature(0.5) // Higher creativity for descriptions
                ->withMaxTokens(500)
                ->generate();

            return $response->text;
        } catch (PrismRateLimitedException $e) {
            Log::warning("AI Description Rate Limited [{$e->getCode()}]: ".$e->getMessage());

            return 'المساعد مشغول حالياً، يرجى المحاولة لاحقاً.';
        } catch (\Exception $e) {
            Log::error('AI Description Error: '.$e->getMessage());

            return null;
        }
    }
}
