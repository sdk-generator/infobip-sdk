<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MachineDetectionRequest extends DTO
{
    #[Range(min: 1, max: 5)]
    public float $detectionTime;

    #[Required]
    public bool $enabled;

    #[Format('int32'), Range(max: 60)]
    public int $messageDetectionTimeout;
}
