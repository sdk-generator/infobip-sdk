<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630BinaryContent extends DTO
{
    #[RequestOnly, Format('int32')]
    public int $dataCoding;

    #[RequestOnly, Format('int32')]
    public int $esmClass;

    #[RequestOnly, Required, Length(min: 1)]
    public string $hex;
}
