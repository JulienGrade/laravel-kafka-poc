<?php

namespace App\Kafka\Handlers;

class DemoHandler
{
    public function __invoke($message): void
    {
        $key = method_exists($message, 'getKey') ? $message->getKey() : null;
        $body = method_exists($message, 'getBody') ? $message->getBody() : (array) $message;

        echo "[DEMO] Received key={$key}\n";

        logger()->info('Kafka message received', [
            'key'  => $key,
            'body' => $body,
            'raw_class' => is_object($message) ? get_class($message) : gettype($message),
        ]);
    }
}
