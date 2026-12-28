<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BusinessIdentifierType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GlobalIntermediaryIdentificationNumber extends DTO
{
    #[Required, Pattern('([A-NP-Z0-9]{6})\\.([A-NP-Z0-9]{5})\\.(LE|SL|ME|BR|SP)\\.(\\d{3})'), Length(min: 19, max: 19)]
    public string $id;

    public BusinessIdentifierType $type;
}
