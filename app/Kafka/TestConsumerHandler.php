<?php

namespace App\Kafka;

use Junges\Kafka\Contracts\Handler as HandlerContract;

class TestConsumerHandler implements HandlerContract
{
    public function __invoke($message): void
    {
        // Handle the consumed message
        logger()->info('Received Kafka message', [
            'topic' => $message->getTopicName(),
            'message' => $message->getBody(),
            'key' => $message->getKey(),
        ]);
    }

    public function onConnection(): string
    {
        return 'sqs'; // Specify your queue connection
    }

    public function onQueue(): string
    {
        return 'kafka-handlers'; // Specify your queue name
    }
}
