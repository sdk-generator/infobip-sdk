<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveBlocklistEvent\Post\Content;
use \InfobipSDK\Enums\BlocklistEventType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlocklistEvent extends DTO
{
    #[Required]
    public Content $content;

    #[Required]
    public BlocklistEventType $event;

    #[Required]
    public string $messageId;

    #[Required]
    public string $receivedAt;
}
