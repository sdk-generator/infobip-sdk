<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConversionEventRequestConversions;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ConversionEventRequest extends DTO
{
    #[Required, Items(min: 1, max: 1000)]
    public ConversionEventRequestConversions $conversions;

    public string $sourceId;
}
