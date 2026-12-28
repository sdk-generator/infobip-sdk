<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Omni\Resource1\Advanced\Post\Status;
use \InfobipSDK\DTOs\Omni\Resource1\Logs\Get\Price;
use \InfobipSDK\Enums\Omni\Resource1\Logs\Get\OmniChannel;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class OmniLog extends DTO
{
    #[ResponseOnly]
    public string $bulkId;

    public OmniChannel $channel;

    #[ResponseOnly]
    public string $doneAt;

    #[ResponseOnly]
    public string $from;

    #[ResponseOnly]
    public string $mccMnc;

    #[ResponseOnly]
    public int $messageCount;

    #[ResponseOnly]
    public string $messageId;

    public Price $price;

    #[ResponseOnly]
    public string $sentAt;

    public Status $status;

    #[ResponseOnly]
    public string $text;

    #[ResponseOnly]
    public string $to;
}
