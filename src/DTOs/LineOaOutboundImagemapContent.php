<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineOaOutboundImagemapContent\Actions;
use \InfobipSDK\Enums\LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaOutboundImagemapContent extends DTO
{
    #[Required]
    public LineOaOutboundContentType $type;

    #[Required, Length(min: 1, max: 50)]
    public Actions $actions;

    #[Required, Length(min: 0, max: 400)]
    public string $altText;

    #[Required]
    public BaseSize $baseSize;

    #[Required, Length(min: 0, max: 1000)]
    public string $baseUrl;

    public Video $video;
}
