<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class BinaryContent2 extends DTO
{
    #[Format('int32')]
    public int $dataCoding;

    #[Format('int32')]
    public int $esmClass;

    #[Length(min: 1)]
    public string $hex;
}
