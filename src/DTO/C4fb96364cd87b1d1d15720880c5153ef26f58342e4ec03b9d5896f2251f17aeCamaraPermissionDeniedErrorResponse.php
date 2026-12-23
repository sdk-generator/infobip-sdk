<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraPermissionDeniedErrorResponse extends DTO
{
    public string $code;

    public string $message;

    #[Format('int32')]
    public int $status;
}
