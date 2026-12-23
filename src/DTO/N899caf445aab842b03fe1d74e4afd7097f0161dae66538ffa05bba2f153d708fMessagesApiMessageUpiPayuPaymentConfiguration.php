<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessagePaymentConfigurationType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageUpiPayuPaymentConfiguration extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessagePaymentConfigurationType $type;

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
