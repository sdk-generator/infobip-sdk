<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoSangdamButtonType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamOpenUrlButton extends DTO
{
    public KakaoSangdamButtonType $type;

    #[Length(min: 0, max: 28)]
    public string $name;

    #[Pattern(''), Length(min: 0, max: 500)]
    public string $urlMobile;

    #[Pattern(''), Length(min: 0, max: 500)]
    public string $urlPc;
}
