<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{BubbleDirection, LineNotificationContainerType};
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class BubbleFlexContainer extends DTO
{
    public LineNotificationContainerType $type;

    #[Discriminator('layout', ['BASELINE' => BaselineBoxComponent::class, 'HORIZONTAL' => HorizontalVerticalBoxComponent::class, 'VERTICAL' => HorizontalVerticalBoxComponent::class])]
    public BaselineBoxComponent|HorizontalVerticalBoxComponent $body;

    public BubbleDirection $direction;

    #[Discriminator('layout', ['BASELINE' => BaselineBoxComponent::class, 'HORIZONTAL' => HorizontalVerticalBoxComponent::class, 'VERTICAL' => HorizontalVerticalBoxComponent::class])]
    public BaselineBoxComponent|HorizontalVerticalBoxComponent $footer;

    #[Discriminator('layout', ['BASELINE' => BaselineBoxComponent::class, 'HORIZONTAL' => HorizontalVerticalBoxComponent::class, 'VERTICAL' => HorizontalVerticalBoxComponent::class])]
    public BaselineBoxComponent|HorizontalVerticalBoxComponent $header;

    public ImageComponent $hero;

    public ComponentStyle $styles;
}
