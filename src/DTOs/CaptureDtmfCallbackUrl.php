<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MarkupHttpMethod;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CaptureDtmfCallbackUrl extends DTO
{
    public bool $callOnEmpty;

    public MarkupHttpMethod $method;

    #[Required, Length(min: 1)]
    public string $url;
}
