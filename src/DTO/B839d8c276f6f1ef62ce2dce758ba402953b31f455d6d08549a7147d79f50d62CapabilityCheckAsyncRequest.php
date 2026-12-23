<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CapabilityCheckAsyncRequest extends DTO
{
    public Create2faApplicationContentType $notifyContentType;

    public string $notifyUrl;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CapabilityCheckOptions $options;

    #[Required, Items(min: 1, max: 10000)]
    public Strings $phoneNumbers;

    #[Required, Length(min: 1)]
    public string $sender;
}
