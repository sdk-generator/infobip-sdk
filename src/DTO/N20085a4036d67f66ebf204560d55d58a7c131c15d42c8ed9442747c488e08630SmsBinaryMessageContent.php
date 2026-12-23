<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsBinaryMessageContent extends DTO
{
    #[Format('int32')]
    public int $dataCoding;

    #[Format('int32')]
    public int $esmClass;

    #[Length(min: 1)]
    public string $hex;
}
