<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BusinessIdentifierType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class LegalEntityIdentifier extends DTO
{
    #[Required, Pattern('(\\d{4})(00)([A-Z0-9]{12})(\\d{2})'), Length(min: 20, max: 20)]
    public string $id;

    public BusinessIdentifierType $type;
}
