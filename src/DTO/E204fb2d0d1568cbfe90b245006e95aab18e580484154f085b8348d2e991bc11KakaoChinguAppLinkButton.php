<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11KakaoChinguButtonType;
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11KakaoChinguAppLinkButton extends DTO
{
    #[RequestOnly, Required, Length(min: 1, max: 28)]
    public string $buttonText;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11KakaoChinguButtonType $type;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $androidScheme;

    #[RequestOnly, Length(min: 1, max: 500)]
    public string $iosScheme;
}
