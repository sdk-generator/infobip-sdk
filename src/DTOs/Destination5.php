<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class Destination5 extends DTO
{
    #[Length(min: 0, max: 200)]
    public string $messageId;

    #[Format('int32')]
    public int $networkId;

    #[Required, Length(min: 0, max: 64)]
    public string $to;
}
