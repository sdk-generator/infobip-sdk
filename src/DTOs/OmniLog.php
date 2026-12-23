<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OmniChannel2;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class OmniLog extends DTO
{
    #[ResponseOnly]
    public string $bulkId;

    public OmniChannel2 $channel;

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

    public Price8 $price;

    #[ResponseOnly]
    public string $sentAt;

    public Status7 $status;

    #[ResponseOnly]
    public string $text;

    #[ResponseOnly]
    public string $to;
}
