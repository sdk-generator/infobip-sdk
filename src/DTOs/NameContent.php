<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class NameContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $firstName;

    #[Required, Length(min: 1)]
    public string $formattedName;

    public string $lastName;

    public string $middleName;

    public string $namePrefix;

    public string $nameSuffix;
}
