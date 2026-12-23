<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class KakaoSangdamMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings2 $schedule;
}
