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

    #[Length(min: 1)]
    public string $address;

    public float $latitude;

    public float $longitude;

    #[Length(min: 1)]
    public string $replyToken;

    public int $timestamp;

    public string $title;
}
