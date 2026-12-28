<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Advanced\Post;

use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Name extends DTO
{
    #[RequestOnly, Required]
    public string $firstName;

    #[RequestOnly, Required]
    public string $formattedName;

    #[RequestOnly]
    public string $lastName;

    #[RequestOnly]
    public string $middleName;

    #[RequestOnly]
    public string $namePrefix;

    #[RequestOnly]
    public string $nameSuffix;
}
