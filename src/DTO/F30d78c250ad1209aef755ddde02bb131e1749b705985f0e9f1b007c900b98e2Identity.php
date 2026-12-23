<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2Identity extends DTO
{
    #[Required]
    public bool $acknowledged;

    #[Required]
    public string $createdAt;

    #[Required, Length(min: 1)]
    public string $hash;
}
