<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class CallTimeoutApiModel extends DTO
{
    #[Format('int32'), Range(min: 3, max: 60)]
    public int $inbound;

    #[Format('int32'), Range(min: 3, max: 60)]
    public int $outbound;
}
