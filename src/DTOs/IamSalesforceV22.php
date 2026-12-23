<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IamSalesforceV22 extends DTO
{
    public string $contactId;

    public string $leadId;
}
