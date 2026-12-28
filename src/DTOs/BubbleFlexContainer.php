<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{BubbleDirection, ContainerType};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class BubbleFlexContainer extends DTO
{
    public ContainerType $type;

    #[Discriminator('layout', ['BASELINE' => BaselineBoxComponent::class, 'HORIZONTAL' => HorizontalVerticalBoxComponent::class, 'VERTICAL' => HorizontalVerticalBoxComponent::class])]
    public BaselineBoxComponent|HorizontalVerticalBoxComponent $body;

    #[Required]
    public BubbleDirection $direction;

    #[Discriminator('layout', ['BASELINE' => BaselineBoxComponent::class, 'HORIZONTAL' => HorizontalVerticalBoxComponent::class, 'VERTICAL' => HorizontalVerticalBoxComponent::class])]
    public BaselineBoxComponent|HorizontalVerticalBoxComponent $footer;

    #[Discriminator('layout', ['BASELINE' => BaselineBoxComponent::class, 'HORIZONTAL' => HorizontalVerticalBoxComponent::class, 'VERTICAL' => HorizontalVerticalBoxComponent::class])]
    public BaselineBoxComponent|HorizontalVerticalBoxComponent $header;

    public ImageComponent $hero;

    public ComponentStyle $styles;
}
