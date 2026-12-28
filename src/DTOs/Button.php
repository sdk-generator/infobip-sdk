<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\LineNotificationContainer\{MessageAction, PostbackAction, UriAction};
use \InfobipSDK\Enums\{Gravity, TextPosition};
use \InfobipSDK\Enums\Button\Height;
use \InfobipSDK\Enums\Image\ComponentType;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class Button extends DTO
{
    public ComponentType $type;

    #[Discriminator('type', ['MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class]), Required]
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

    public TextPosition $position;

    public Style $style;
}
