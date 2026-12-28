<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\SssRequestV2;

use \InfobipSDK\Enums\SenderType;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class Priority extends DTO
{
    #[Required, Format('int32'), Range(min: 1, max: 4)]
    public int $priority;

    #[Required]
    public SenderType $senderType;
}
