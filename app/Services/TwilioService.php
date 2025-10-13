<?php

namespace App\Services;

use Twilio\Rest\Client;

class TwilioService
{
    protected $client;
    protected $twilioPhoneNumber;

    public function __construct()
    {
        $this->client = new Client(env('TWILIO_SID'),env('TWILIO_AUTH_TOKEN'));
        $this->twilioPhoneNumber = env('TWILIO_PHONE_NUMBER');
    }

    public function sendWhatsAppMessage($to, $message)
    {
        $message = $this->client->messages->create(
            "whatsapp:" . $to,
            [
                "from" => "whatsapp:" . $this->twilioPhoneNumber,
                "body" => $message,
            ]
        );

        return $message->sid;
    }
}
