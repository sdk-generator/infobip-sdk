<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BusinessIdentifierType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class DataUniversalNumberingSystemNumber extends DTO
{
    #[Required, Pattern('\\d{9}'), Length(min: 9, max: 9)]
    public string $id;

    public BusinessIdentifierType $type;
}
