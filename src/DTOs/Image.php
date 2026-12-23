<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Alignment, AspectMode, ComponentType2, Gravity, Position2};
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    #[Discriminator('type', ['MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public MessageAction|PostbackAction|UriAction $action;

    public Alignment $align;

    public AspectMode $aspectMode;

    public string $aspectRatio;

    public string $backgroundColor;

    #[Format('int32'), Range(min: 0, max: 20)]
    public int $flex;

    public Gravity $gravity;

    public string $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public Position2 $position;

    public string $size;

    public ComponentType2 $type;

    #[Required, Length(min: 1)]
    public string $url;
}
