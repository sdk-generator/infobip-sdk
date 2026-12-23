<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866Action;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866CollectableApiModel extends DTO
{
    #[Required]
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866Action $action;

    #[Required, Length(min: 1, max: 36)]
    public string $code;

    #[Required, Length(min: 1, max: 64)]
    public string $value;
}
