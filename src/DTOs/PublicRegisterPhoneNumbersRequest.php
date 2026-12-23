<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class PublicRegisterPhoneNumbersRequest extends DTO
{
    #[Required]
    public string $jobName;

    #[Required, Items(min: 1, max: 100)]
    public Strings $phoneNumbers;
}
