<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99ContactName extends DTO
{
    #[RequestOnly]
    public string $name;

    #[RequestOnly]
    public string $parentUserId;

    #[RequestOnly]
    public string $phoneNumber;

    #[RequestOnly]
    public string $userId;

    #[RequestOnly]
    public string $username;
}
