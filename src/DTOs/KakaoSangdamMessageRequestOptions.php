<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\KakaoSangdam\Resource1\Messages\Post\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class KakaoSangdamMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
