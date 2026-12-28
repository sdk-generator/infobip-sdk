<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Rcs\Resource1\Senders\Post;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Phone extends DTO
{
    #[Required, Length(min: 1, max: 25)]
    public string $label;

    #[Required, Pattern('^\\+?[0-9 \\-().]{1,30}$')]
    public string $phoneNumber;
}
