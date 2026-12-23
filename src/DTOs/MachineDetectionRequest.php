<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class MachineDetectionRequest extends DTO
{
    #[Range(min: 1, max: 5)]
    public float $detectionTime;

    #[Required]
    public bool $enabled;

    #[Format('int32'), Range(max: 60)]
    public int $messageDetectionTimeout;
}
