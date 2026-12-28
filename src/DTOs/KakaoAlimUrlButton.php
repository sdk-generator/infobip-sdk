<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{KakaoAlimButtonType, KakaoAlimUrlButtonTarget};
use \SDKRuntime\Attributes\{Length, Pattern, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class KakaoAlimUrlButton extends DTO
{
    #[RequestOnly, Required, Length(min: 1, max: 28)]
    public string $buttonText;

    public KakaoAlimButtonType $type;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $buttonUrl;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $buttonUrlMobile;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $buttonUrlPc;

    #[RequestOnly, Pattern('^out$')]
    public KakaoAlimUrlButtonTarget $target;
}
