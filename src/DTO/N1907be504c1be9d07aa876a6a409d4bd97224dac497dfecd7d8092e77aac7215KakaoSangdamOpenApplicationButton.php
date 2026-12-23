<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamButtonType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOpenApplicationButton extends DTO
{
    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamButtonType $type;

    #[Pattern(''), Length(min: 0, max: 500)]
    public string $fallbackUrlMobile;

    #[Pattern(''), Length(min: 0, max: 500)]
    public string $fallbackUrlPc;

    #[Length(min: 0, max: 28)]
    public string $name;

    #[Length(min: 0, max: 500)]
    public string $schemeAndroid;

    #[Length(min: 0, max: 500)]
    public string $schemeIos;
}
