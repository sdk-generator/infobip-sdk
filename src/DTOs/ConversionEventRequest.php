<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConversionEventModelArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ConversionEventRequest extends DTO
{
    #[Required, Length(min: 1, max: 1000)]
    public ConversionEventModelArray $conversions;

    public string $sourceId;
}
