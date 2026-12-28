<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoSangdamInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamInboundExpiredSessionContent extends DTO
{
    public KakaoSangdamInboundContentType $type;

    #[Required]
    public string $sentAt;

    #[Required, Length(min: 1)]
    public string $sessionId;
}
