<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaInboundFileContent extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaInboundContentType $type;

    #[Length(min: 1)]
    public string $fileName;

    public int $fileSize;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaInboundAttachment $moAttachment;

    #[Length(min: 1)]
    public string $replyToken;

    public int $timestamp;
}
