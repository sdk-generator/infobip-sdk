<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CampaignCreatePayload extends DTO
{
    #[Required]
    public string $activeFrom;

    #[Required]
    public string $activeUntil;

    public string $imageUrl;

    public StringMap $keywordSpec;

    #[Required]
    public string $name;

    public CampaignSettings $settings;
}
