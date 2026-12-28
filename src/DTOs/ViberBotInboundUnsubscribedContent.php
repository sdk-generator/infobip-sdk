<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ViberBotInboundUnsubscribedContent extends DTO
{
    public ViberBotInboundContentType $type;

    #[Required]
    public string $messageToken;

    #[Required]
    public int $timestamp;

    #[Required]
    public string $userId;
}
