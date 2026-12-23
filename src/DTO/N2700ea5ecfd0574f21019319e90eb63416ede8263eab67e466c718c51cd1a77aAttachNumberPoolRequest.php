<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aAttachNumberPoolRequest extends DTO
{
    #[Length(min: 1, max: 100)]
    public string $numberPoolId;

    #[Length(min: 1, max: 1000)]
    public string $reason;
}
