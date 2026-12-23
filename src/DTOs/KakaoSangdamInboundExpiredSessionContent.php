<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoSangdamInboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class KakaoSangdamInboundExpiredSessionContent extends DTO
{
    public KakaoSangdamInboundContentType $type;

    public string $sentAt;

    #[Length(min: 1)]
    public string $sessionId;
}
