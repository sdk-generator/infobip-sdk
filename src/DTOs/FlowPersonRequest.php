<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FlowPersonRequest\FlowVariables;
use \InfobipSDK\DTOs\Communication\Resource1\Flows\ByCampaignId\Participants\Post\IamPersonV2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FlowPersonRequest extends DTO
{
    public FlowVariables $flowVariables;

    #[Required]
    public IamPersonV2 $personData;
}
