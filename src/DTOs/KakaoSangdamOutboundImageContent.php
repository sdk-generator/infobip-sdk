<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoSangdamOutboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class KakaoSangdamOutboundImageContent extends DTO
{
    public KakaoSangdamOutboundContentType $type;

    #[Length(min: 0, max: 1000)]
    public string $url;
}
