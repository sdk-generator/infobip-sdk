<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundButtonReplyContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public Context4 $context;

    #[Length(min: 0, max: 256)]
    public string $id;

    #[Length(min: 0, max: 20)]
    public string $title;
}
