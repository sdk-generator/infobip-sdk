<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignResponse extends DTO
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

    public N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignSettings $settings;
}
