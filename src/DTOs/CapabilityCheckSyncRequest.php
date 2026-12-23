<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class CapabilityCheckSyncRequest extends DTO
{
    public CapabilityCheckOptions $options;

    #[Required, Items(min: 1, max: 500)]
    public Strings $phoneNumbers;

    #[Required, Length(min: 1)]
    public string $sender;
}
