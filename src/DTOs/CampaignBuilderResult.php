<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CampaignBuilderResultStatus;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class CampaignBuilderResult extends DTO
{
    public string $error;

    #[Discriminator('campaignType', ['SHORT_CODE' => ShortCodeCampaignBuilderResultData::class, 'TEN_DIGIT_LONG_CODE' => TenDlcCampaignBuilderResultData::class, 'TOLL_FREE_NUMBER' => TollFreeCampaignBuilderResultData::class])]
    public ShortCodeCampaignBuilderResultData|TenDlcCampaignBuilderResultData|TollFreeCampaignBuilderResultData $result;

    public CampaignBuilderResultStatus $status;
}
