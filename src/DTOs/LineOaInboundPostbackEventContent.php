<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundPostbackEventContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $data;

    public string $paramDate;

    public string $paramDatetime;

    public string $paramTime;

    #[Required, Length(min: 1)]
    public string $replyToken;

    #[Required]
    public int $timestamp;
}
