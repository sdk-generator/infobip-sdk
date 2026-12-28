<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CallLink\Resource1\Links\Get;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class MachineDetection extends DTO
{
    #[Range(min: 1, max: 5)]
    public float $detectionTime;

    public bool $enabled;
}
