<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundLocationContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $address;

    #[Required]
    public float $latitude;

    #[Required]
    public float $longitude;

    #[Required, Length(min: 1)]
    public string $replyToken;

    #[Required]
    public int $timestamp;

    public string $title;
}
