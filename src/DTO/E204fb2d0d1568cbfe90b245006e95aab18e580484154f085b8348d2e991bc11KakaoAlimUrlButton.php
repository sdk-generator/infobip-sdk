<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ButtonType, Target};
use \SDKRuntime\Attributes\{Length, Pattern, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11KakaoAlimUrlButton extends DTO
{
    #[RequestOnly, Required, Length(min: 1, max: 28)]
    public string $buttonText;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ButtonType $type;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $buttonUrl;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $buttonUrlMobile;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $buttonUrlPc;

    #[RequestOnly, Pattern('^out$')]
    public Target $target;
}
