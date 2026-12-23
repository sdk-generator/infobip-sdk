<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class TemplateLocationHeaderContent extends DTO
{
    #[Required]
    public string $type;

    #[Range(min: -90, max: 90)]
    public float $latitude;

    #[Range(min: -180, max: 180)]
    public float $longitude;
}
