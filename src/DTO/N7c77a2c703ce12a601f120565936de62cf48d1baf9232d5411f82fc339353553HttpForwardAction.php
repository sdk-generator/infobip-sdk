<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8MarkupHttpMethod,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ContentType,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoActionType
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553HttpForwardAction extends DTO
{
    public string $description;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoActionType $type;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ContentType $contentType;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8MarkupHttpMethod $httpMethod;

    #[Length(min: 1)]
    public string $url;
}
