<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WABAConversionEventRequestConversions;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class WABAConversionEventRequest extends DTO
{
    #[Required, Items(min: 1, max: 1000)]
    public WABAConversionEventRequestConversions $conversions;

    #[Required]
    public string $sourceId;
}
