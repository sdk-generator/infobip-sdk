<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PublicCheckReputationRequest extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public Strings $phoneNumbers;
}
