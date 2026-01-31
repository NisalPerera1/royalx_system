<?php

namespace App\Services;

use Twilio\Rest\Client;

class TwilioSMSService
{
    public static function send($to, $message)
    {
        $sid    = config('services.twilio.sid');
        $token  = config('services.twilio.token');
        $from   = config('services.twilio.from');

        try {
            $twilio = new Client($sid, $token);
            $twilio->messages->create($to, [
                "from" => $from,
                "body" => $message
            ]);
            return true;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
