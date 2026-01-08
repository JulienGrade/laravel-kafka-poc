<?php

namespace App\Console\Commands;

use App\Kafka\Handlers\DemoHandler;
use Carbon\Exceptions\Exception;
use Illuminate\Console\Command;
use Junges\Kafka\Exceptions\ConsumerException;
use Junges\Kafka\Facades\Kafka;

class ConsumeDemoPoc extends Command
{
    protected $signature = 'consume:demo-poc';
    protected $description = 'Consume Kafka topic demo.poc and log messages';

    /**
     * @throws Exception
     * @throws ConsumerException
     */
    public function handle(): int
    {
        $this->info('Consuming topic: ' . env('KAFKA_TOPIC', 'demo.poc') . ' (CTRL+C to stop)');

        $consumer = \Junges\Kafka\Facades\Kafka::consumer([env('KAFKA_TOPIC', 'demo.poc')])
            ->withBrokers(env('KAFKA_BROKERS', 'kafka:9092'))
            ->withHandler(new \App\Kafka\Handlers\DemoHandler())
            ->withAutoCommit()
            ->build();

        $consumer->consume();

        return self::SUCCESS;
    }
}
