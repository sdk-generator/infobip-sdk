<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ComponentType2, Gravity, Height, Position2};
use \SDKRuntime\Attributes\{Discriminator, Format, Range};
use \SDKRuntime\Models\DTO;

final class Button extends DTO
{
    public ComponentType2 $type;

    #[Discriminator('type', ['MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public MessageAction|PostbackAction|UriAction $action;

    public string $color;

    #[Format('int32'), Range(min: 0, max: 20)]
    public int $flex;

    public Gravity $gravity;

    public Height $height;

    public string $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public Position2 $position;

    public Style $style;
}
