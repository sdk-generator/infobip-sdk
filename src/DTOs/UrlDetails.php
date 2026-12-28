<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class UrlDetails extends DTO
{
    public string $comment;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
