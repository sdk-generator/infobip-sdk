<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\BatchCreateRequest;

use \SDKRuntime\Models\DTO;

final class IamSalesforceV2 extends DTO
{
    public string $contactId;

    public string $leadId;
}
