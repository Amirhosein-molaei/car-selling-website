<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Send an SMS. With the "log" driver (default) the message is written to the log.
     * With the "kavenegar" driver it is sent with the Kavenegar REST API.
     */
    public function send(string $phone, string $message): void
    {
        $driver = config('services.sms.driver', 'log');

        if ($driver === 'kavenegar' && filled(config('services.kavenegar.key'))) {
            try {
                Http::asForm()
                    ->post('https://api.kavenegar.com/v1/'.config('services.kavenegar.key').'/sms/send.json', array_filter([
                        'receptor' => $phone,
                        'message' => $message,
                        'sender' => config('services.kavenegar.sender'),
                    ]))
                    ->throw();

                return;
            } catch (\Throwable $e) {
                Log::error('SMS send failed: '.$e->getMessage());
            }
        }

        Log::info("SMS to {$phone}: {$message}");
    }
}
