<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\ContactInformation;

use \InfobipSDK\DTOs\People\Resource2\Persons\Get\IamPersonContactsV2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Delete extends DTO
{
    #[Required]
    public IamPersonContactsV2 $contactInformation;
}
