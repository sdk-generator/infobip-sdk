<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62DeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62DeliveryTimeWindow extends DTO
{
    #[Required, Items(min: 1)]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62DeliveryTimeWindowDays $days;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62DeliveryTime $from;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62DeliveryTime $to;
}
