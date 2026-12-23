<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WaitForEom;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class AnsweringMachineDetectionOptions extends DTO
{
    #[Format('int32'), Range(min: 1, max: 60)]
    public int $endOfMessageDetectionTimeout;

    public WaitForEom $waitEndOfMessageDetection;
}
