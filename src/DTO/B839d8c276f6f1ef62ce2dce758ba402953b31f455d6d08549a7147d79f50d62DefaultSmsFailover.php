<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62DefaultSmsFailover extends DTO
{
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RegionalOptions $regional;

    public string $sender;

    #[Required]
    public string $text;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62ValidityPeriod $validityPeriod;
}
