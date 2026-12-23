<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CampaignResponse extends DTO
{
    #[Required]
    public string $accountId;

    #[Required]
    public string $activeFrom;

    #[Required]
    public string $activeUntil;

    public string $dateCreated;

    #[Required]
    public string $id;

    public string $imageUrl;

    public StringMap $keywordSpec;

    #[Required]
    public string $name;

    public CampaignSettings $settings;
}
