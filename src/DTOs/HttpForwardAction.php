<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ContentType, HttpMethod2, MoActionType};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class HttpForwardAction extends DTO
{
    public string $description;

    public MoActionType $type;

    public ContentType $contentType;

    public HttpMethod2 $httpMethod;

    #[Length(min: 1)]
    public string $url;
}
