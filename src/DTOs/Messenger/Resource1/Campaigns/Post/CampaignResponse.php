<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Messenger\Resource1\Campaigns\Post;

use \SDKRuntime\Models\DTO;

final class CampaignResponse extends DTO
{
    public string $adAccountId;

    public string $id;

    public string $name;

    public string $pageId;
}
