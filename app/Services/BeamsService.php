<?php

namespace App\Services;

use GuzzleHttp\Client;

class BeamsService
{
    public static function send($interests, $title, $body)
    {
        $client = new Client();

        $client->post(
            "https://" . config('beams.instance_id') .
            ".pushnotifications.pusher.com/publish_api/v1/instances/" .
            config('beams.instance_id') . "/publishes",
            [
                'headers' => [
                    'Authorization' => 'Bearer ' . config('beams.secret_key'),
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'interests' => (array) $interests,
                    'web' => [
                        'notification' => [
                            'title' => $title,
                            'body' => $body,
                        ],
                    ],
                ],
            ]
        );
    }
}
