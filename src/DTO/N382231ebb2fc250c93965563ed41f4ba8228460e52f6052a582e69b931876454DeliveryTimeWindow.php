<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454DeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454DeliveryTimeWindow extends DTO
{
    #[Required, Items(min: 1)]
    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454DeliveryTimeWindowDays $days;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454DeliveryTime $from;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454DeliveryTime $to;
}
