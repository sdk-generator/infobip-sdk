<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveOrderDetailsOrderItemArray;
use \InfobipSDK\Enums\OrderDetailsType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderDetailsOrder extends DTO
{
    public string $catalogId;

    public InteractiveOrderDetailsDiscount $discount;

    #[Required, Length(min: 1)]
    public InteractiveOrderDetailsOrderItemArray $items;

    public OrderDetailsType $orderDetailsType;

    public InteractiveOrderDetailsOrderExpiration $orderExpiration;

    public InteractiveOrderDetailsDescriptiveAmount $shipping;

    #[Required]
    public InteractiveOrderDetailsAmount $subtotal;

    #[Required]
    public InteractiveOrderDetailsDescriptiveAmount $tax;
}
