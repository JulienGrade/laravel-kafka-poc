<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Junges\Kafka\Facades\Kafka;

Route::post('/produce', function () {
    $payload = [
        'event_id' => (string) Str::uuid(),
        'type' => 'demo.created',
        'at' => now()->toIso8601String(),
        'data' => ['message' => 'Hello Kafka from Laravel'],
    ];

    Kafka::publish()
        ->onTopic(env('KAFKA_TOPIC', 'demo.poc'))
        ->withKafkaKey($payload['event_id'])
        ->withBodyKey('payload', $payload)
        ->send();

    return response()->json(['sent' => true, 'payload' => $payload]);
});
