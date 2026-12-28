<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Line\Resource1\Messages\Post;

use \InfobipSDK\Enums\Position;
use \InfobipSDK\Enums\Line\Resource1\Messages\Post\ComponentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Icon extends DTO
{
    public ComponentType $type;

    public string $aspectRatio;

    public string $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public Position $position;

    public string $size;

    #[Required, Length(min: 1)]
    public string $url;
}
