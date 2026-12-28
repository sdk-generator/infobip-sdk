<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoAlimButtonType;
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class KakaoAlimChatbotSwitchButton extends DTO
{
    #[RequestOnly, Required, Length(min: 1, max: 28)]
    public string $buttonText;

    public KakaoAlimButtonType $type;

    #[RequestOnly, Required, Length(min: 0, max: 50)]
    public string $chatEvent;

    #[RequestOnly, Required, Length(min: 0, max: 50)]
    public string $chatExtra;
}
