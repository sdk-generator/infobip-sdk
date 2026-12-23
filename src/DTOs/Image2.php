<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Image2 extends DTO
{
    #[Length(min: 0, max: 250)]
    public string $link;

    #[Required, Pattern(''), Length(min: 0, max: 250)]
    public string $url;
}
