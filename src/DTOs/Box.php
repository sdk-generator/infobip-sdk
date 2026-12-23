<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BoxContents;
use \InfobipSDK\Enums\{BoxLayout, ComponentType2, Position2};
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class Box extends DTO
{
    #[Discriminator('type', ['MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public MessageAction|PostbackAction|UriAction $action;

    public string $backgroundColor;

    public string $borderColor;

    public string $borderWidth;

    public BoxContents $contents;

    public string $cornerRadius;

    #[Format('int32'), Range(min: 0, max: 20)]
    public int $flex;

    public string $height;

    #[Required]
    public BoxLayout $layout;

    public string $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public string $paddingAll;

    public string $paddingBottom;

    public string $paddingEnd;

    public string $paddingStart;

    public string $paddingTop;

    public Position2 $position;

    public string $spacing;

    public ComponentType2 $type;

    public string $width;
}
