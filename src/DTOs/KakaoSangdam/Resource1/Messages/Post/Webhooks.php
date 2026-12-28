<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoSangdam\Resource1\Messages\Post;

use \InfobipSDK\DTOs\MessageDeliveryReporting;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Webhooks extends DTO
{
    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    public string $contentType;

    public MessageDeliveryReporting $delivery;
}
