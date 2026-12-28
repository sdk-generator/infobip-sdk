<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class DomainIpPoolUpdateApiRequest extends DTO
{
    #[Required, Format('int32'), Range(min: 0, max: 49)]
    public int $priority;
}
