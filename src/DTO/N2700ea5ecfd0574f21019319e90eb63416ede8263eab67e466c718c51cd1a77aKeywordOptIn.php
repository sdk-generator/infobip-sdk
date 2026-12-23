<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aKeywordOptIn extends DTO
{
    #[Length(min: 20, max: 1024)]
    public string $callToAction;

    public Strings $keywords;
}
