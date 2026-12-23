<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundListReplyContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public Context4 $context;

    #[Length(min: 0, max: 72)]
    public string $description;

    #[Length(min: 0, max: 200)]
    public string $id;

    #[Length(min: 0, max: 24)]
    public string $title;
}
