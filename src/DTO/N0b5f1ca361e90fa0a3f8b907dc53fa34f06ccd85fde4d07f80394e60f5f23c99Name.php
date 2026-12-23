<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99Name extends DTO
{
    #[RequestOnly]
    public string $firstName;

    #[RequestOnly]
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
