<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type14;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class D1778b306237beb41d9922fd3fd38c085ddcf463c618d1f8ceed148892c3020dSystemEventResponseContent extends DTO
{
    #[RequestOnly]
    public string $description;

    #[RequestOnly]
    public string $hash;

    #[RequestOnly]
    public Type14 $type;

    #[RequestOnly]
    public string $userId;

    #[RequestOnly]
    public string $userNumber;
}
