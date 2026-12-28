<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\HorizontalVerticalBoxComponent\Contents;
use \InfobipSDK\Enums\{BoxLayout, Spacing};
use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\ComponentType;
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class HorizontalVerticalBoxComponent extends DTO
{
    #[Discriminator('type', ['MESSAGE' => MessageButtonAction::class, 'POSTBACK' => PostbackButtonAction::class, 'URI' => UriButtonAction::class])]
    public MessageButtonAction|PostbackButtonAction|UriButtonAction $action;

    #[Required, Length(min: 1)]
    public Contents $contents;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    #[Required]
    public BoxLayout $layout;

    public Spacing $margin;

    public Spacing $spacing;

    public ComponentType $type;
}
