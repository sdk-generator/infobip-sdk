<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CarouselFreeFormHead extends DTO
{
    #[Required, Length(min: 0, max: 50)]
    public string $content;

    #[Required, Length(min: 0, max: 20)]
    public string $header;

    #[Required]
    public Image2 $image;

    public string $schemeAndroid;

    public string $schemeIos;

    public string $urlMobile;

    public string $urlPc;
}
