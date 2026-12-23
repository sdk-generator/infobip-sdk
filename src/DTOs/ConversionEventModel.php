<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConversionEventModelDetails;
use \InfobipSDK\Enums\ConversionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ConversionEventModel extends DTO
{
    public string $conversionTime;

    #[Required, Length(min: 1)]
    public string $ctwaClickId;

    public ConversionEventModelDetails $details;

    #[Required]
    public ConversionType $type;
}
