<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\MessagesApiMessagePaymentConfigurationType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessagePgPayuPaymentConfiguration extends DTO
{
    #[Required]
    public MessagesApiMessagePaymentConfigurationType $type;

    public MessagesApiMessagePaymentBeneficiary $beneficiary;

    #[Items(min: 0, max: 4)]
    public Strings $callbackData;

    public string $id;

    #[Length(min: 1, max: 60)]
    public string $name;
}
