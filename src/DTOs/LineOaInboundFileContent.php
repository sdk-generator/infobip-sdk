<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundFileContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $fileName;

    #[Required]
    public int $fileSize;

    #[Required]
    public LineOaInboundAttachment $moAttachment;

    #[Required, Length(min: 1)]
    public string $replyToken;

    #[Required]
    public int $timestamp;
}
