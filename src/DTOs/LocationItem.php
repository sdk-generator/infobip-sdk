<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class LocationItem extends DTO
{
    #[Range(min: -90, max: 90)]
    public float $latitude;

    #[Range(min: -180, max: 180)]
    public float $longitude;

    #[Range(min: 0)]
    public float $radius;

    #[Required, Length(min: 1)]
    public string $title;
}
