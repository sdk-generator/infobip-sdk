<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Line\Resource1\Messages\Post;

use \InfobipSDK\Enums\{AspectMode, Gravity, LineAlignment, Position};
use \InfobipSDK\Enums\Line\Resource1\Messages\Post\ComponentType;
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    #[Discriminator('type', ['MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public MessageAction|PostbackAction|UriAction $action;

    public LineAlignment $align;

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

    public Position $position;

    public string $size;

    public ComponentType $type;

    #[Required, Length(min: 1)]
    public string $url;
}
