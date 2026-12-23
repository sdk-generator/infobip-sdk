<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LineType;
use \SDKRuntime\Models\DTO;

final class CarrierInfo extends DTO
{
    public ?LineType $lineType;

    public ?OriginalNetwork $originalNetwork;

    public ?bool $ported;

    public ?PortedNetwork $portedNetwork;
}
