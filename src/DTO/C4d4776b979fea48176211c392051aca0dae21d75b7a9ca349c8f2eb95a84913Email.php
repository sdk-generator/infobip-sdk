<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913Email extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public string $address;

    #[Required, Length(min: 1, max: 25)]
    public string $label;
}
