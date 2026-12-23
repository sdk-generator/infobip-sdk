<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CarouselCommerceHead extends DTO
{
    #[Required, Length(min: 1)]
    public string $content;

    #[Required, Length(min: 1)]
    public string $header;

    public string $imageUrl;

    public string $schemeAndroid;

    public string $schemeIos;

    public string $urlMobile;

    public string $urlPc;
}
