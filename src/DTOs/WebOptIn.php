<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class WebOptIn extends DTO
{
    #[Length(min: 20, max: 1024)]
    public string $callToAction;

    #[Pattern(''), Length(min: 11, max: 255)]
    public string $url;
}
