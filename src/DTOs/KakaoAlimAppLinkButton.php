<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoAlimButtonType;
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class KakaoAlimAppLinkButton extends DTO
{
    #[RequestOnly, Required, Length(min: 1, max: 28)]
    public string $buttonText;

    public KakaoAlimButtonType $type;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $androidScheme;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $buttonUrlMobile;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $buttonUrlPc;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $iosScheme;
}
