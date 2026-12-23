<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class AutoResponseAction extends DTO
{
    #[ResponseOnly]
    public bool $editable;

    #[Required]
    public MoActionType $type;

    public DeliveryTimeWindow13 $deliveryTimeWindow;

    #[Length(min: 0, max: 1080)]
    public string $message;

    public string $sender;
}
