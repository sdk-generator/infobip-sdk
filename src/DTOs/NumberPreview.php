<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class NumberPreview extends DTO
{
    public string $countryCode;

    public string $number;

    public string $numberKey;
}
