<?php
namespace Ahoura\Connector\GapGPT;

if (!defined('ABSPATH')) { exit; }

/** Price snapshot and safe diagnostic messages for the writing assistant. */
final class Billing {
    public const MODEL = 'gpt-4o-mini';
    public const PRICE_DATE = '2026-12-08';

    /** USD per million uncached input and output tokens, respectively. */
    public static function rates(): array {
        return [
            'gpt-4o-mini' => [0.15, 0.6],
            'gpt-6-luna' => [0.1, 0.5],
            'qwen3.8-flash' => [0.15, 0.47],
            'gapgpt-deepseek-v4.1-flash' => [0.15, 0.6],
            'gapgpt-gemma-26b-a4b' => [0.08, 0.32],
            'gpt-6.1-terra' => [1.0, 5.0],
            'gpt-6.2-sol' => [2.0, 10.0],
            'gpt-6-astra' => [10.0, 50.0],
            'claude-haiku-5-5' => [0.1, 0.5],
            'claude-sonnet-5-5' => [2.0, 10.0],
            'claude-opus-5-5' => [4.0, 20.0],
            'claude-fable-5-2' => [8.0, 40.0],
            'gemini-3.5-flash-lite' => [0.3, 2.5],
            'gemini-3.8-flash' => [0.75, 3.75],
            'gemini-4-hydrogen' => [1.5, 7.5],
            'gemini-4-argon' => [2.0, 10.0],
            'gemini-4-carbon' => [2.0, 10.0],
            'gemini-3.1-pro-preview' => [2.0, 12.0],
            'grok-4.6' => [2.0, 6.0],
            'deepseek-v4.1-flash' => [0.15, 0.6],
            'deepseek-v4-pro' => [1.74, 3.48],
            'kimi-3' => [3.0, 15.0],
            'glm-5.3' => [1.4, 1.4],
            'gpt-5.5' => [5.0, 30.0],
            'gpt-5.2-pro' => [21.0, 126.0],
            'o3' => [2.0, 8.0],
            'gpt-4o' => [2.5, 10.0],
            'gpt-5.4-mini' => [0.75, 4.5],
            'gpt-5.4-nano' => [0.2, 1.25],
            'o4-mini' => [1.1, 4.4],
            'gpt-chat-latest' => [5.0, 30.0],
            'o3-mini' => [1.1, 4.4],
            'gemini-flash-lite-latest' => [0.25, 1.5],
            'gemma-3-27b-it' => [0.1, 0.4],
            'deepseek-v4-flash-vision-exp' => [0.14, 0.14],
            'deepseek-r1' => [0.55, 2.2],
            'deepseek-reasoner' => [0.14, 0.28],
            'qwen3-coder' => [0.25, 2.0],
            'qwen3.6-35b-a3b' => [0.1, 0.9],
            'gapgpt-qwen-3.6' => [0.25, 2.0],
            'gapgpt-qwen-3.6-thinking' => [0.25, 2.0],
            'glm-5.3-flash' => [0.15, 0.5],
            'kimi-k3' => [3.0, 15.0],
            'qwen-plus' => [0.4, 1.2],
            'mimo-v2.6-flash' => [0.14, 0.28],
            'mimo-v2.6-pro' => [0.43, 0.87],
            'minimax-m3' => [0.3, 1.2],
            'gpt-5.6-luna' => [0.2, 1.2],
            'gpt-6-sol' => [2.0, 10.0],
            'gpt-6.1-sol' => [2.0, 10.0],
            'gpt-5.6-terra' => [2.0, 12.0],
            'gpt-5.6-sol' => [2.5, 15.0],
            'claude-haiku-4-5' => [1.0, 5.0],
            'claude-sonnet-5' => [2.0, 10.0],
            'claude-sonnet-4-5' => [3.0, 15.0],
            'claude-sonnet-4-6' => [3.0, 15.0],
            'claude-opus-4-5' => [5.0, 25.0],
            'claude-opus-4-6' => [5.0, 25.0],
            'claude-opus-4-7' => [5.0, 25.0],
            'claude-opus-4-8' => [5.0, 25.0],
            'claude-opus-5' => [5.0, 25.0],
            'claude-fable-5' => [10.0, 50.0],
            'claude-fable-5-1' => [10.0, 50.0],
            'gemini-2.5-flash-lite' => [0.1, 0.4],
            'gemini-3.1-flash-lite' => [0.25, 1.5],
            'gemini-2.5-flash' => [0.3, 2.5],
            'gemini-3-flash-preview' => [0.5, 3.0],
            'gemini-3.6-flash' => [0.75, 3.75],
            'gemini-3.7-flash' => [0.75, 3.75],
            'gemini-3.5-flash' => [1.5, 9.0],
            'gemini-2.5-pro' => [1.25, 10.0],
            'grok-4.3' => [1.25, 2.5],
            'grok-4.5' => [2.0, 6.0],
            'deepseek-v4-flash' => [0.14, 0.28],
            'glm-4.7' => [0.6, 2.2],
            'glm-5.2' => [1.4, 4.4],
            'gpt-5.4' => [2.5, 15.0],
            'gpt-5.2' => [1.75, 10.5],
            'gpt-5' => [1.25, 10.0],
            'gpt-4.1' => [2.0, 8.0],
            'gpt-5.1' => [1.25, 10.0],
            'gpt-5-mini' => [0.25, 2.0],
            'gpt-5-nano' => [0.05, 0.4],
            'gpt-4.1-mini' => [0.4, 1.6],
            'gpt-4.1-nano' => [0.1, 0.4],
            'glm-4-flash' => [0.014, 0.014],
        ];
    }
    public const PORTAL = 'https://gapgpt.ir/platform-v2';

    public static function describe(string $code, string $message): string {
        $value = strtolower($code . ' ' . $message);
        if (preg_match('/insufficient|credit|balance|payment.required|quota|\b402\b/', $value)) {
            return 'احتمال کمبود اعتبار یا اتمام سهمیه؛ موجودی دقیق را در پنل GapGPT بررسی کنید.';
        }
        if (preg_match('/unauthorized|invalid.api.key|authentication|\b401\b/', $value)) {
            return 'کلید API نامعتبر است یا احراز هویت انجام نشد. تنظیمات Connectors را بررسی کنید.';
        }
        if (preg_match('/rate.limit|too.many.requests|\b429\b/', $value)) {
            return 'محدودیت تعداد درخواست؛ کمی بعد دوباره تلاش کنید.';
        }
        if (preg_match('/model|\b404\b|\b403\b|forbidden/', $value)) {
            return 'مدل انتخاب‌شده در دسترس نیست یا دسترسی کافی ندارید. مدل دیگری به صورت خودکار انتخاب نمی‌شود.';
        }
        if (preg_match('/timeout|timed.out|curl error 28/', $value)) {
            return 'مهلت اتصال پایان یافت. ممکن است هزینه پردازش کسر شده باشد.';
        }
        return 'خطای ارتباط یا پردازش GapGPT؛ وضعیت اتصال و حساب را بررسی کنید.';
    }

    public static function usage($result, string $model): string {
        try { $usage = $result->getTokenUsage()->toArray(); }
        catch (\Throwable $error) { return 'اطلاعات مصرف در دسترس نیست.'; }
        $input = $usage['inputTokens'] ?? $usage['promptTokens'] ?? null;
        $output = $usage['outputTokens'] ?? $usage['completionTokens'] ?? null;
        if (!is_numeric($input) || !is_numeric($output) || $input < 0 || $output < 0) {
            return 'سرویس تعداد توکن قابل محاسبه ارائه نکرد.';
        }
        $rate = self::rates()[$model] ?? null;
        if ($rate === null) { return sprintf('ورودی: %d | خروجی: %d | تعرفه نامشخص', $input, $output); }
        $cost = ($input * $rate[0] + $output * $rate[1]) / 1000000;
        return sprintf('ورودی: %d | خروجی: %d | هزینه تخمینی: $%.8f', $input, $output, $cost);
    }
}
