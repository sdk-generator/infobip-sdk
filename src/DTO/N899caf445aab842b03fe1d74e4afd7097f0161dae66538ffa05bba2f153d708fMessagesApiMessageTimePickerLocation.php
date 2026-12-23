<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageTimePickerLocation extends DTO
{
    #[Required, Range(min: -90, max: 90)]
    public float $latitude;

    #[Required, Range(min: -180, max: 180)]
    public float $longitude;

    #[Required, Length(min: 1)]
    public string $name;

    #[Range(min: 0, max: 1000000)]
    public float $radius;
}
