<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CarouselFreeFormElement extends DTO
{
    #[Required]
    public CarouselFreeFormElementAttachment $attachment;

    #[Required, Length(min: 0, max: 20)]
    public string $header;

    #[Required, Length(min: 0, max: 180)]
    public string $message;
}
