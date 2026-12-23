<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ButtonType;
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class KakaoAlimChatbotSwitchButton extends DTO
{
    #[RequestOnly, Required, Length(min: 1, max: 28)]
    public string $buttonText;

    public ButtonType $type;

    #[RequestOnly, Length(min: 0, max: 50)]
    public string $chatEvent;

    #[RequestOnly, Length(min: 0, max: 50)]
    public string $chatExtra;
}
