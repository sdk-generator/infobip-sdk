<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OrderContentProductItems;
use \InfobipSDK\Enums\Type;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class OrderContent extends DTO
{
    public Context $context;

    public Identity $identity;

    public Referral $referral;

    public Type $type;

    #[Required, Length(min: 0)]
    public string $catalogId;

    #[Required, Items(min: 1)]
    public OrderContentProductItems $productItems;

    public string $text;
}
