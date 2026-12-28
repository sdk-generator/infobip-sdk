<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineNotificationContainer;

use \InfobipSDK\Enums\TextPosition;
use \InfobipSDK\Enums\Image\ComponentType;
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

    public TextPosition $position;

    public string $size;

    #[Required, Length(min: 1)]
    public string $url;
}
