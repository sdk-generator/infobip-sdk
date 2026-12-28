<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoActionType;
use \InfobipSDK\Enums\Numbers\Resource2\Numbers\ByNumberKey\Sms\Get\{ContentType, HttpMethod};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class HttpForwardAction extends DTO
{
    public string $description;

    public MoActionType $type;

    public ContentType $contentType;

    public HttpMethod $httpMethod;

    #[Required, Length(min: 1)]
    public string $url;
}
