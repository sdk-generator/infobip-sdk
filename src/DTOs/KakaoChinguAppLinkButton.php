<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoChinguButtonType;
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguAppLinkButton extends DTO
{
    #[RequestOnly, Required, Length(min: 1, max: 28)]
    public string $buttonText;

    public KakaoChinguButtonType $type;

    #[RequestOnly, Required, Length(min: 1, max: 500)]
    public string $androidScheme;

    #[RequestOnly, Required, Length(min: 1, max: 500)]
    public string $iosScheme;
}
