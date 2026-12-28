<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AppleMfbEventOptions extends DTO
{
    public Platform $platform;

    public KakaoSangdamMessageValidityPeriod $validityPeriod;
}
