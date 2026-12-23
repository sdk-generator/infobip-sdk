<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DialData extends DTO
{
    public string $callId;

    public int $duration;

    #[Format('int32')]
    public int $errorCodeId;

    public string $errorCodeName;
}
