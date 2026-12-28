<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{AspectMode, Gravity, LineAlignment, Spacing};
use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\{ComponentType, ImageSize};
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class ImageComponent extends DTO
{
    #[Discriminator('type', ['MESSAGE' => MessageButtonAction::class, 'POSTBACK' => PostbackButtonAction::class, 'URI' => UriButtonAction::class])]
    public MessageButtonAction|PostbackButtonAction|UriButtonAction $action;

    public LineAlignment $align;

    public AspectMode $aspectMode;

    public string $aspectRatio;

    public string $backgroundColor;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    public Gravity $gravity;

    public Spacing $margin;

    public ImageSize $size;

    public ComponentType $type;

    #[Required, Pattern('https://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?(jpg|png)$'), Length(min: 1)]
    public string $url;
}
