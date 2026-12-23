<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class NumberVerifyResponseDto extends DTO
{
    public bool $devicePhoneNumberVerified;
}
