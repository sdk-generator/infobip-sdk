<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SimSwapCheckDto\ProceedOn;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class SimSwapCheckDto extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $period;

    public ProceedOn $proceedOn;
}
