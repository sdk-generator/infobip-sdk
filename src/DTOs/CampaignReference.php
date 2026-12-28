<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CampaignReference extends DTO
{
    public string $campaign;

    #[Format('int32')]
    public int $campaignId;

    #[Format('int32')]
    public int $versionId;
}
