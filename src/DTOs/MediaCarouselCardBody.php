<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MediaCarouselCardBody extends DTO
{
    #[Required, Length(min: 0, max: 160)]
    public string $text;
}
