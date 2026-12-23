<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\BlocklistEventType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWithFormat2 extends DTO
{
    #[Required]
    public BlocklistEventType $event;

    #[Required]
    public string $format;
}
