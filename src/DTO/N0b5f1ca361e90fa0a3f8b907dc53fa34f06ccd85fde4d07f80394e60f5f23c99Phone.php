<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2PhoneType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99Phone extends DTO
{
    #[RequestOnly]
    public string $phone;

    #[RequestOnly]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2PhoneType $type;

    #[RequestOnly]
    public string $waId;
}
