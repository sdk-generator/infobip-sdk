<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\CapabilityCheckAsyncRequestNotifyContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class CapabilityCheckAsyncRequest extends DTO
{
    public CapabilityCheckAsyncRequestNotifyContentType $notifyContentType;

    public string $notifyUrl;

    public CapabilityCheckOptions $options;

    #[Required, Items(min: 1, max: 10000)]
    public Strings $phoneNumbers;

    #[Required, Length(min: 1)]
    public string $sender;
}
