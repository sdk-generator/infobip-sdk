<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\KakaoSangdamOutboundContentType;
use \SDKRuntime\Models\DTO;

final class KakaoSangdamOutboundTerminateSessionContent extends DTO
{
    public KakaoSangdamOutboundContentType $type;
}
