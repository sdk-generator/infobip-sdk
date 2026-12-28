<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\People\Resource2\Persons\Get\IamPersonContactsV2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PersonDestinationRequest extends DTO
{
    #[Required]
    public IamPersonContactsV2 $contactInformation;
}
