<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsConversationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsConversationStartedInfo extends DTO
{
    #[Required]
    public string $endTime;

    #[Required]
    public string $id;

    #[Required]
    public string $startTime;

    #[Required]
    public RcsConversationType $type;
}
