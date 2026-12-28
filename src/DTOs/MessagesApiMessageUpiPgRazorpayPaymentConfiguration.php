<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\MessagesApiMessagePaymentConfigurationType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageUpiPgRazorpayPaymentConfiguration extends DTO
{
    #[Required]
    public MessagesApiMessagePaymentConfigurationType $type;

    public MessagesApiMessagePaymentBeneficiary $beneficiary;

    public StringMap $callbackData;

    public string $id;

    #[Length(min: 1, max: 60)]
    public string $name;
}
