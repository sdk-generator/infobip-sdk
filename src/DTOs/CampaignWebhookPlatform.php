<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CampaignWebhookPlatform extends DTO
{
    public string $applicationId;

    public string $entityId;
}
