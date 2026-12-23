<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveOrderUPIPayUPaymentDetails extends DTO
{
    #[Required]
    public string $type;

    #[Items(min: 0, max: 5)]
    public Strings $callbackData;

    #[Length(min: 1, max: 50)]
    public string $customerEmail;

    #[Length(min: 1, max: 60)]
    public string $customerFirstName;

    #[Length(min: 0, max: 20)]
    public string $customerLastName;

    #[Length(min: 1, max: 25)]
    public string $id;

    #[Length(min: 1, max: 100)]
    public string $productDescription;
}
