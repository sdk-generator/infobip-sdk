<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CampaignWebhookPlatform extends DTO
{
    public string $applicationId;

    public string $entityId;
}
