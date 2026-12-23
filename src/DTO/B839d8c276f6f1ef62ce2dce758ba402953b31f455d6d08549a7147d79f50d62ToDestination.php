<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62ToDestination extends DTO
{
    #[Length(min: 0, max: 200)]
    public string $messageId;

    #[Required, Length(min: 1)]
    public string $to;
}
