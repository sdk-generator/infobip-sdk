<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoSangdam\Resource1\Messages\Post;

use \InfobipSDK\DTOs\SendingSpeedLimit;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class RequestSchedulingSettings extends DTO
{
    #[Length(min: 0, max: 100)]
    public string $bulkId;

    public string $sendAt;

    public SendingSpeedLimit $sendingSpeedLimit;
}
