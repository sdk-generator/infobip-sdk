<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Line\Resource1\Messages\Post;

use \InfobipSDK\Collections\Line\Resource1\Messages\Post\SpanArray;
use \InfobipSDK\Enums\{Gravity, LineAlignment, Position, Weight};
use \InfobipSDK\Enums\Line\Resource1\Messages\Post\ComponentType;
use \SDKRuntime\Attributes\{Discriminator, Format, Range};
use \SDKRuntime\Models\DTO;

final class Text extends DTO
{
    public ComponentType $type;

    #[Discriminator('type', ['MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public MessageAction|PostbackAction|UriAction $action;

    public LineAlignment $align;

    public string $color;

    public SpanArray $contents;

    #[Format('int32'), Range(min: 0, max: 20)]
    public int $flex;

    public Gravity $gravity;

    public string $margin;

    #[Format('int32'), Range(min: 0)]
    public int $maxLines;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public Position $position;

    public string $size;

    public string $text;

    public Weight $weight;

    public bool $wrap;
}
