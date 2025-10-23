<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Junges\Kafka\Facades\Kafka;
use Junges\Kafka\Contracts\ConsumerMessage;

class KafkaConsumeMessage extends Command
{
    protected $signature = 'kafka:consume';
    protected $description = 'Consume messages from Kafka';

    public function handle()
    {
        $consumer = Kafka::consumer(['test-topic'])
            ->withHandler(function (ConsumerMessage $message) {
                logger()->info('Kafka message received', [
                    'body' => $message->getBody(),
                ]);

                $this->info('Message received: ' . json_encode($message->getBody()));
            })
            ->build();

        $this->info('Listening for messages on topic: test-topic');
        $consumer->consume();
    }
}
