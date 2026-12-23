<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N999e23a63911c41e6f288f288564c4bc2e6a35a6f2a9edba53ecac8c52fe9339OMNIChannel;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Fccfa6f52b47dd30d36e2c1fad9bb5d494251b453352b21aeb7a407c6f1eeb5cApiReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public N999e23a63911c41e6f288f288564c4bc2e6a35a6f2a9edba53ecac8c52fe9339OMNIChannel $channel;

    public string $doneAt;

    public Fccfa6f52b47dd30d36e2c1fad9bb5d494251b453352b21aeb7a407c6f1eeb5cError $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Fccfa6f52b47dd30d36e2c1fad9bb5d494251b453352b21aeb7a407c6f1eeb5cPrice $price;

    public string $sentAt;

    public Fccfa6f52b47dd30d36e2c1fad9bb5d494251b453352b21aeb7a407c6f1eeb5cStatus $status;

    public string $to;
}
