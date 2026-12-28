<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamMessageDestination extends DTO
{
    #[Length(min: 0, max: 200)]
    public string $messageId;

    #[Required, Length(min: 1)]
    public string $to;
}
