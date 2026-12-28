<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class DialToManyOptions extends DTO
{
    #[Format('int32'), Range(min: 1)]
    public int $maxCallDuration;

    public bool $parallel;

    public string $senderId;
}
