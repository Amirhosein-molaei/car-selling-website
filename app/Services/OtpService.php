<?php

namespace App\Services;

use App\Models\OtpCode;

class OtpService
{
    public const CODE_TTL_SECONDS = 120;

    public const MAX_ATTEMPTS = 5;

    public const RESEND_COOLDOWN_SECONDS = 60;

    public function __construct(private SmsService $sms) {}

    /**
     * Convert Persian/Arabic digits to Latin digits and normalise the phone number.
     */
    public static function normalizePhone(?string $phone): string
    {
        $phone = strtr((string) $phone, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);

        $phone = preg_replace('/[\s\-()]/', '', $phone);

        if (str_starts_with($phone, '+98')) {
            $phone = '0'.substr($phone, 3);
        } elseif (str_starts_with($phone, '0098')) {
            $phone = '0'.substr($phone, 4);
        } elseif (str_starts_with($phone, '98') && strlen($phone) === 12) {
            $phone = '0'.substr($phone, 2);
        }

        return $phone;
    }

    public static function isValidPhone(string $phone): bool
    {
        return (bool) preg_match('/^09\d{9}$/', $phone);
    }

    /**
     * Create a new OTP code and send it with SMS. Older unused codes for the same
     * phone and intent are thrown away.
     */
    public function send(string $phone, string $intent): OtpCode
    {
        OtpCode::where('phone', $phone)
            ->where('intent', $intent)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $code = (string) random_int(100000, 999999);

        $otp = OtpCode::create([
            'phone' => $phone,
            'code' => $code,
            'intent' => $intent,
            'expires_at' => now()->addSeconds(self::CODE_TTL_SECONDS),
        ]);

        $this->sms->send($phone, "کد تایید ماشین‌بان: {$code}");

        return $otp;
    }

    /**
     * Check the code. Each wrong try counts; after too many tries the code is dead.
     */
    public function verify(string $phone, string $intent, string $code): bool
    {
        $otp = OtpCode::where('phone', $phone)
            ->where('intent', $intent)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $otp || $otp->expires_at->isPast() || $otp->attempts >= self::MAX_ATTEMPTS) {
            return false;
        }

        if (! hash_equals($otp->code, $code)) {
            $otp->increment('attempts');

            return false;
        }

        $otp->update(['used_at' => now()]);

        return true;
    }

    public function canResend(string $phone, string $intent): bool
    {
        $last = OtpCode::where('phone', $phone)
            ->where('intent', $intent)
            ->latest('id')
            ->first();

        return ! $last || $last->created_at->diffInSeconds(now()) >= self::RESEND_COOLDOWN_SECONDS;
    }
}
