<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\BatchCreateRequest;

use \SDKRuntime\Models\DTO;

final class IamIntegrationsV2 extends DTO
{
    public IamSalesforceV2 $salesforce;
}
