<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsInboundContentType;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsInboundFileContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $contentType;

    #[Required, Length(min: 1)]
    public string $name;

    #[Required, Range(min: 0)]
    public int $size;

    #[Required]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $url;
}
