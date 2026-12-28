<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderUPIPayUPaymentDetails extends DTO
{
    #[Required]
    public string $type;

    #[Length(min: 0, max: 5)]
    public Strings $callbackData;

    #[Required, Length(min: 1, max: 50)]
    public string $customerEmail;

    #[Required, Length(min: 1, max: 60)]
    public string $customerFirstName;

    #[Length(min: 0, max: 20)]
    public string $customerLastName;

    #[Required, Length(min: 1, max: 25)]
    public string $id;

    #[Required, Length(min: 1, max: 100)]
    public string $productDescription;
}
