<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Junges\Kafka\Facades\Kafka;

class KafkaProduceMessage extends Command
{
    protected $signature = 'kafka:produce';
    protected $description = 'Send a message to Kafka';

    public function handle()
    {
        Kafka::asyncPublish('broker')->onTopic('topic-name');
    }
}
