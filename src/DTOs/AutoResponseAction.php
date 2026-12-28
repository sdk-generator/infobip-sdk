<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Numbers\Resource2\Numbers\ByNumberKey\Sms\Get\DeliveryTimeWindow;
use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class AutoResponseAction extends DTO
{
    #[ResponseOnly]
    public bool $editable;

    #[Required]
    public MoActionType $type;

    public DeliveryTimeWindow $deliveryTimeWindow;

    #[Required, Length(min: 0, max: 1080)]
    public string $message;

    public string $sender;
}
