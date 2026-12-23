<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TextContents;
use \InfobipSDK\Enums\{Alignment, ComponentType2, Gravity, Position2, Weight};
use \SDKRuntime\Attributes\{Discriminator, Format, Range};
use \SDKRuntime\Models\DTO;

final class Text extends DTO
{
    public ComponentType2 $type;

    #[Discriminator('type', ['MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public MessageAction|PostbackAction|UriAction $action;

    public Alignment $align;

    public string $color;

    public TextContents $contents;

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

    public Position2 $position;

    public string $size;

    public string $text;

    public Weight $weight;

    public bool $wrap;
}
