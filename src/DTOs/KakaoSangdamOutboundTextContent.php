<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoSangdamOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamOutboundTextContent extends DTO
{
    public KakaoSangdamOutboundContentType $type;

    #[Required, Length(min: 0, max: 1000)]
    public string $text;
}
