<?php

namespace App\Services;

use App\Models\Job;
use App\Models\Category;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    /**
     * Call the configured AI provider or fallback to intelligent local assistant.
     */
    public function ask(string $prompt): string
    {
        $apiKey = config('services.ai.key');
        $model = config('services.ai.model', 'gemini-1.5-flash');

        if (!empty($apiKey)) {
            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

            try {
                $response = Http::timeout(10)->post($endpoint, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ]
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $aiText = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
                    if ($aiText) {
                        return $aiText;
                    }
                }

                Log::error('AI API error response', ['body' => $response->body()]);
            } catch (\Exception $e) {
                Log::error('AI API exception', ['message' => $e->getMessage()]);
            }
        }

        // Intelligent local assistant fallback
        return $this->smartFallbackResponse($prompt);
    }

    /**
     * Generate context-rich, helpful answers based on prompt content and database records.
     */
    protected function smartFallbackResponse(string $prompt): string
    {
        $lowerPrompt = mb_strtolower($prompt);
        $isArabic = preg_match('/[\x{0600}-\x{06FF}]/u', $prompt);

        // 1. Greetings
        if (preg_match('/(hello|hi|hey|welcome|مرحبا|اهلا|أهلا|سلام|ازيك|ازي حضرتك)/iu', $lowerPrompt)) {
            if ($isArabic) {
                return "أهلاً بك! 👋 أنا مساعدك المهني الذكي في **AI JobHub**.\n\nكيف يمكنني مساعدتك اليوم؟ يمكنك سؤالي عن:\n- **تحسين السيرة الذاتية (Resume)**\n- **الاستعداد لمقابلات العمل (Interview Prep)**\n- **الوظائف المتاحة والمهارات المطلوبة**\n- **نصائح لتطوير مسارك المهني**";
            }
            return "Hello! 👋 I'm your AI Career Advisor at **AI JobHub**.\n\nHow can I help you today? You can ask me about:\n- **Resume improvement tips**\n- **Interview preparation strategies**\n- **Top skills for in-demand jobs**\n- **Career path guidance**";
        }

        // 2. Interview preparation
        if (preg_match('/(interview|مقابلة|انترفيو|اسئلة)/iu', $lowerPrompt)) {
            if ($isArabic) {
                return "🎯 **أهم النصائح للنجاح في مقابلات العمل:**\n\n1. **افهم متطلبات الوظيفة:** راجع المهارات المطلوبة في إعلان الوظيفة وتأكد من تجهيز أمثلة عملية من مشاريعك السابقة.\n2. **طريقة STAR:** اشرح تجاربك بأسلوب (Situation, Task, Action, Result) لتوضيح إنجازاتك بالأرقام.\n3. **الأسئلة التقنية:** استعد لشرح هيكلية مشاريعك (Architecture)، كيفية حل المشاكل (Problem Solving)، وقواعد البيانات.\n4. **اطرح أسئلة ذكية:** اسأل المحاور عن بيئة العمل وثقافة الفريق والتحديات القادمة.";
            }
            return "🎯 **Key Interview Preparation Tips:**\n\n1. **Analyze Job Requirements:** Review the listed tech stack and prepare concrete examples from your past projects.\n2. **Use the STAR Method:** Structure your answers with Situation, Task, Action, and Result.\n3. **Technical Deep-Dive:** Be ready to explain your system architecture decisions and database optimization skills.\n4. **Ask Smart Questions:** Inquire about team workflows, code review practices, and company growth plans.";
        }

        // 3. Resume / CV advice
        if (preg_match('/(resume|cv|سيرة|سيرة ذاتية|سي في)/iu', $lowerPrompt)) {
            if ($isArabic) {
                return "📄 **نصائح ذهبية لتحسين سيرتك الذاتية:**\n\n- **الوضوح والإيجاز:** اجعل سيرتك الذاتية في حدود صفحة إلى صفحتين مع تصميم بسيط يقبله نظام ATS.\n- **التركيز على المهارات:** أضف وسوم مهاراتك الدقيقة (مثل Laravel, MySQL, REST APIs).\n- **إبراز النتائج:** بدلاً من كتابة 'طوّرت موقع'، اكتب 'طوّرت منصة خفّضت وقت التحميل بنسبة 30%'.\n- **روابط المشاريع:** أضف رابط حسابك على GitHub أو معرض أعمالك.";
            }
            return "📄 **Top Resume Enhancement Tips:**\n\n- **ATS-Friendly Formatting:** Keep your layout clean and structured so applicant tracking systems parse it easily.\n- **Showcase Specific Skills:** List concrete tools and frameworks (e.g., PHP 8.3, Laravel, Docker, Tailwind CSS).\n- **Quantify Impact:** Focus on measurable results (e.g., 'Optimized database queries reducing latency by 40%').\n- **Include Project Links:** Provide clickable links to your GitHub and live applications.";
        }

        // 4. Job search & skills advice
        $sampleJobs = Job::with('category')->latest()->take(3)->get();
        $jobListText = "";
        foreach ($sampleJobs as $job) {
            $jobListText .= "- **{$job->title}** ({$job->work_type} - \${$job->salary}) | المهارات: {$job->required_skills}\n";
        }

        if ($isArabic) {
            return "💡 **تحليل الفرص والمهارات المتاحة:**\n\nبناءً على قاعدة بيانات **AI JobHub** الحالية، إليك بعض أحدث الوظائف النشطة ومجالات الطلب:\n\n{$jobListText}\n\n**نصيحة مهنية:** احرص على تحديث مهاراتك في ملفك الشخصي لتزيد نسبة التوافق (Match Score) وتظهر في مقدمة ترشيحات الشركات!";
        }

        return "💡 **Market Insights & Active Positions:**\n\nBased on current **AI JobHub** listings, here are recent open roles and requested skills:\n\n{$jobListText}\n\n**Tip:** Keep your profile skills up to date to boost your Match Percentage score and land top interviews!";
    }
}
