<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\AddChannelButton;

use \InfobipSDK\Enums\KakaoAlim\Button\ButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UrlButton extends DTO
{
    public ButtonType $type;

    #[Required, Length(min: 0, max: 28)]
    public string $name;

    #[Length(min: 0, max: 3)]
    public string $target;

    #[Required, Length(min: 0, max: 500)]
    public string $urlMobile;

    #[Length(min: 1, max: 500)]
    public string $urlPc;
}
