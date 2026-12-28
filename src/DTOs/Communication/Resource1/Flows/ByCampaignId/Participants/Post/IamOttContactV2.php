<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Communication\Resource1\Flows\ByCampaignId\Participants\Post;

use \InfobipSDK\Collections\Communication\Resource1\Flows\ByCampaignId\Participants\Post\IamOttContactV2\SystemData;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class IamOttContactV2 extends DTO
{
    #[ResponseOnly]
    public string $applicationId;

    #[ResponseOnly]
    public SystemData $systemData;

    #[ResponseOnly]
    public string $userId;
}
