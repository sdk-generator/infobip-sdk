<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\MessagesApiMessagePaymentConfigurationType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageUpiPayuPaymentConfiguration extends DTO
{
    #[Required]
    public MessagesApiMessagePaymentConfigurationType $type;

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

    #[Length(min: 1, max: 60)]
    public string $name;

    #[Length(min: 1, max: 100)]
    public string $productDescription;
}
