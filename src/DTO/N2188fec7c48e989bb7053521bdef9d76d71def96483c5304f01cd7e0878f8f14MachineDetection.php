<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14MachineDetection extends DTO
{
    #[Range(min: 1, max: 5)]
    public float $detectionTime;

    public bool $enabled;
}
