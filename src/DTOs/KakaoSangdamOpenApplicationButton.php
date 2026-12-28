<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoSangdamButtonType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamOpenApplicationButton extends DTO
{
    public KakaoSangdamButtonType $type;

    #[Pattern(''), Length(min: 0, max: 500)]
    public string $fallbackUrlMobile;

    #[Pattern(''), Length(min: 0, max: 500)]
    public string $fallbackUrlPc;

    #[Required, Length(min: 0, max: 28)]
    public string $name;

    #[Required, Length(min: 0, max: 500)]
    public string $schemeAndroid;

    #[Required, Length(min: 0, max: 500)]
    public string $schemeIos;
}
