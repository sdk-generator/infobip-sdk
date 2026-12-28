<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InboundName extends DTO
{
    public string $firstName;

    public string $formattedName;

    public string $lastName;

    public string $middleName;

    public string $namePrefix;

    public string $nameSuffix;
}
