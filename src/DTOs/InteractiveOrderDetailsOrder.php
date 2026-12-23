<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveOrderDetailsOrderItems;
use \InfobipSDK\Enums\OrderDetailsType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderDetailsOrder extends DTO
{
    public string $catalogId;

    public InteractiveOrderDetailsDiscount $discount;

    #[Required, Items(min: 1)]
    public InteractiveOrderDetailsOrderItems $items;

    public OrderDetailsType $orderDetailsType;

    public InteractiveOrderDetailsOrderExpiration $orderExpiration;

    public InteractiveOrderDetailsDescriptiveAmount $shipping;

    #[Required]
    public InteractiveOrderDetailsAmount $subtotal;

    #[Required]
    public InteractiveOrderDetailsDescriptiveAmount $tax;
}
