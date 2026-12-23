<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamOutboundButtonListContentButtons;
use \InfobipSDK\Enums\KakaoSangdamOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamOutboundButtonListContent extends DTO
{
    public KakaoSangdamOutboundContentType $type;

    #[Items(min: 1, max: 5)]
    public KakaoSangdamOutboundButtonListContentButtons $buttons;

    #[Length(min: 0, max: 1000)]
    public string $text;
}
