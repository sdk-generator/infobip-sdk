<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\KakaoSangdamMessageRequestOptions\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class KakaoSangdamMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
