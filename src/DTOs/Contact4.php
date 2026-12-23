<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Contact4 extends DTO
{
    #[Required, Length(min: 0, max: 28)]
    public string $name;

    #[Required, Length(min: 0, max: 18)]
    public string $phoneNumber;
}
