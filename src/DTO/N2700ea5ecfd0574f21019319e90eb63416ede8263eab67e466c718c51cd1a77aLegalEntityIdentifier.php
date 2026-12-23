<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBusinessIdentifierType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aLegalEntityIdentifier extends DTO
{
    #[Pattern('(\\d{4})(00)([A-Z0-9]{12})(\\d{2})'), Length(min: 20, max: 20)]
    public string $id;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBusinessIdentifierType $type;
}
