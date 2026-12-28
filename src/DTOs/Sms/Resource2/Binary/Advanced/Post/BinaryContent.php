<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource2\Binary\Advanced\Post;

use \SDKRuntime\Attributes\{Format, Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class BinaryContent extends DTO
{
    #[RequestOnly, Format('int32')]
    public int $dataCoding;

    #[RequestOnly, Format('int32')]
    public int $esmClass;

    #[RequestOnly, Required, Length(min: 1)]
    public string $hex;
}
