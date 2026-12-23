<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{ContentType, MarkupHttpMethod, MoActionType};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class HttpForwardAction extends DTO
{
    public string $description;

    public MoActionType $type;

    public ContentType $contentType;

    public MarkupHttpMethod $httpMethod;

    #[Length(min: 1)]
    public string $url;
}
