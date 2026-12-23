<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\InteractiveOrderDetailsOrderItems;
use \InfobipSDK\Enums\MessagesApiMessageOrderDetailsType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderDetailsOrder extends DTO
{
    public string $catalogId;

    public InteractiveOrderDetailsDiscount $discount;

    #[Required, Items(min: 1)]
    public InteractiveOrderDetailsOrderItems $items;

    public MessagesApiMessageOrderDetailsType $orderDetailsType;

    public InteractiveOrderDetailsOrderExpiration $orderExpiration;

    public InteractiveOrderDetailsDescriptiveAmount $shipping;

    #[Required]
    public InteractiveOrderDetailsAmount $subtotal;

    #[Required]
    public InteractiveOrderDetailsDescriptiveAmount $tax;
}
