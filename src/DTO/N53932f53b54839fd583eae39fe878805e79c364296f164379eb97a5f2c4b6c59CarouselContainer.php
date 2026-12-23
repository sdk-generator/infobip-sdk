<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselContainerContents;
use \InfobipSDK\Enums\N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineNotificationContainerType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselContainer extends DTO
{
    #[Required]
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineNotificationContainerType $type;

    #[Items(min: 1, max: 10)]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselContainerContents $contents;
}
