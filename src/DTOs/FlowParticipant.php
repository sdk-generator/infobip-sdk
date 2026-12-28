<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ValueMap;
use \InfobipSDK\DTOs\Communication\Resource1\Flows\ByCampaignId\Participants\Post\IamPersonV2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FlowParticipant extends DTO
{
    #[Required]
    public WebhookPersonUniqueField $identifyBy;

    public IamPersonV2 $person;

    public ValueMap $variables;
}
