<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MetaConversionModelArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WABAConversionEventRequest extends DTO
{
    #[Required, Length(min: 1, max: 1000)]
    public MetaConversionModelArray $conversions;

    #[Required]
    public string $sourceId;
}
