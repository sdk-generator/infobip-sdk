<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class WhatsAppEventOptions extends DTO
{
    public Platform $platform;

    public KakaoSangdamMessageValidityPeriod $validityPeriod;
}
