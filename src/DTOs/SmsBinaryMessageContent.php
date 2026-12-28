<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class SmsBinaryMessageContent extends DTO
{
    #[Format('int32')]
    public int $dataCoding;

    #[Format('int32')]
    public int $esmClass;

    #[Required, Length(min: 1)]
    public string $hex;
}
