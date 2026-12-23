<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoSangdamButtonType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamChatbotSwitchButton extends DTO
{
    public KakaoSangdamButtonType $type;

    #[Pattern('[A-Za-z0-9_]{1,100}'), Length(min: 0, max: 100)]
    public string $event;

    #[Length(min: 0, max: 28)]
    public string $name;
}
