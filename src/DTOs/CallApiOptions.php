<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\CallApiOptions\HttpMethod;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallApiOptions extends DTO
{
    #[Required]
    public string $body;

    public bool $collectResponse;

    public StringMap $headers;

    #[Required]
    public HttpMethod $method;
}
