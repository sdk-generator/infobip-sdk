<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PublicRegisterPhoneNumbersRequest extends DTO
{
    #[Required]
    public string $jobName;

    #[Required, Length(min: 1, max: 100)]
    public Strings $phoneNumbers;
}
