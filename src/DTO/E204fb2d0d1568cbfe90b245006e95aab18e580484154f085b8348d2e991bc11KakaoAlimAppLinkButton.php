<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ButtonType;
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11KakaoAlimAppLinkButton extends DTO
{
    #[RequestOnly, Required, Length(min: 1, max: 28)]
    public string $buttonText;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ButtonType $type;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $androidScheme;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $buttonUrlMobile;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $buttonUrlPc;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $iosScheme;
}
