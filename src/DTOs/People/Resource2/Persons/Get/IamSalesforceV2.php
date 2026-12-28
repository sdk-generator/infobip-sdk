<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Get;

use \SDKRuntime\Models\DTO;

final class IamSalesforceV2 extends DTO
{
    public string $contactId;

    public string $leadId;
}
