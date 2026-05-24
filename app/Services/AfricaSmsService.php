<?php

namespace App\Services;

use AfricasTalking\SDK\AfricasTalking;

class AfricaSmsService
{
    protected $sms;

    public function __construct(AfricasTalking $at)
    {
        $this->sms = $at->sms();
    }

    public function send($to, $message)
    {
        return $this->sms->send([
            'to' => $to,
            'message' => $message,
            'from' => config('africastalking.sms.sender_id')
        ]);
    }
}