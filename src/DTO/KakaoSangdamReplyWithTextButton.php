<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\KakaoSangdamButtonType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class KakaoSangdamReplyWithTextButton extends DTO
{
    public KakaoSangdamButtonType $type;

    #[Length(min: 0, max: 100)]
    public string $extra;

    #[Length(min: 0, max: 28)]
    public string $name;
}
