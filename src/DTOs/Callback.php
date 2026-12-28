<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MarkupHttpMethod;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Callback extends DTO
{
    public string $errorUrl;

    #[Required]
    public MarkupHttpMethod $method;

    #[Required, Length(min: 1)]
    public string $url;
}
