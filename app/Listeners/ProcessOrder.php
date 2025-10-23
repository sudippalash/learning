<?php

namespace App\Listeners;

use Junges\Kafka\Contracts\KafkaConsumerMessage;

class ProcessOrder
{
    public function __invoke(KafkaConsumerMessage $message)
    {
        // Handle incoming Kafka message
        logger()->info('Kafka message received', [
            'topic' => $message->getTopicName(),
            'body' => $message->getBody(),
        ]);
    }
}
