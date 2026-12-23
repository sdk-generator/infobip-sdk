<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamButtonType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamChatbotSwitchButton extends DTO
{
    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamButtonType $type;

    #[Pattern('[A-Za-z0-9_]{1,100}'), Length(min: 0, max: 100)]
    public string $event;

    #[Length(min: 0, max: 28)]
    public string $name;
}
