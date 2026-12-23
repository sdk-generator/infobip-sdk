<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aWebOptIn extends DTO
{
    #[Length(min: 20, max: 1024)]
    public string $callToAction;

    #[Pattern(''), Length(min: 11, max: 255)]
    public string $url;
}
