<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\HorizontalVerticalBoxComponentContents;
use \InfobipSDK\Enums\{BoxLayout, ComponentType4, Spacing};
use \SDKRuntime\Attributes\{Discriminator, Format, Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class HorizontalVerticalBoxComponent extends DTO
{
    #[Discriminator('type', ['MESSAGE' => MessageButtonAction::class, 'POSTBACK' => PostbackButtonAction::class, 'URI' => UriButtonAction::class])]
    public MessageButtonAction|PostbackButtonAction|UriButtonAction $action;

    #[Required, Items(min: 1)]
    public HorizontalVerticalBoxComponentContents $contents;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    #[Required]
    public BoxLayout $layout;

    public Spacing $margin;

    public Spacing $spacing;

    public ComponentType4 $type;
}
