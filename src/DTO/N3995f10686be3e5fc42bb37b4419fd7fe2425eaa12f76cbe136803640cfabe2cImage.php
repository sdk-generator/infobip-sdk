<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cImage extends DTO
{
    #[Length(min: 0, max: 250)]
    public string $link;

    #[Required, Pattern(''), Length(min: 0, max: 250)]
    public string $url;
}
