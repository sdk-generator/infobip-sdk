<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CarouselCommerceFreeFormElement extends DTO
{
    #[Length(min: 0, max: 34)]
    public string $additionalContent;

    #[Required]
    public CarouselCommerceFreeFormElementAttachment $attachment;
}
