<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Name extends DTO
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
