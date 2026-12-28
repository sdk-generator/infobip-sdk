<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Tts\Resource3\Advanced\Post\DeliveryTimeWindow;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ClickToCallApiMessage extends DTO
{
    public bool $anonymization;

    public string $audioFileUrl;

    public DeliveryTimeWindow $deliveryTimeWindow;

    #[Required]
    public string $destinationA;

    #[Required]
    public string $destinationB;

    #[Required]
    public string $from;

    public string $fromB;

    public string $language;

    public string $machineDetection;

    #[Format('int32')]
    public int $maxDuration;

    public string $messageId;

    public string $notifyContentType;

    #[Format('int32')]
    public int $notifyContentVersion;

    public string $notifyUrl;

    public Retry $retry;

    public string $text;

    public Voice $voice;

    #[Format('int32')]
    public int $warningTime;
}
