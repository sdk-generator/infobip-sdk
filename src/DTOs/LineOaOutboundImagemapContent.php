<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineOaOutboundImagemapContentActions;
use \InfobipSDK\Enums\LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaOutboundImagemapContent extends DTO
{
    #[Required]
    public LineOaOutboundContentType $type;

    #[Items(min: 1, max: 50)]
    public LineOaOutboundImagemapContentActions $actions;

    #[Length(min: 0, max: 400)]
    public string $altText;

    public BaseSize $baseSize;

    #[Length(min: 0, max: 1000)]
    public string $baseUrl;

    public Video $video;
}
