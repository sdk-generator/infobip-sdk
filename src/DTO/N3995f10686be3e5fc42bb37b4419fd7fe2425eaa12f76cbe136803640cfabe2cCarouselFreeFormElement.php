<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cCarouselFreeFormElement extends DTO
{
    #[Required]
    public N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cCarouselFreeFormElementAttachment $attachment;

    #[Required, Length(min: 0, max: 20)]
    public string $header;

    #[Required, Length(min: 0, max: 180)]
    public string $message;
}
