<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoSangdamButtonType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamOpenUrlButton extends DTO
{
    public KakaoSangdamButtonType $type;

    #[Required, Length(min: 0, max: 28)]
    public string $name;

    #[Required, Pattern(''), Length(min: 0, max: 500)]
    public string $urlMobile;

    #[Required, Pattern(''), Length(min: 0, max: 500)]
    public string $urlPc;
}
