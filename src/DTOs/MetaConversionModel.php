<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MetaConversionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MetaConversionModel extends DTO
{
    public string $conversionTime;

    #[Required, Length(min: 1)]
    public string $ctwaClickId;

    public ConversionDetails $details;

    #[Required]
    public MetaConversionType $type;
}
