<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Communication\Resource1\Flows\ByCampaignId\Participants\Post;

use \SDKRuntime\Models\DTO;

final class IamSalesforceV2 extends DTO
{
    public string $contactId;

    public string $leadId;
}
