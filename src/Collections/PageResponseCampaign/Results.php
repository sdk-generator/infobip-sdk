<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PageResponseCampaign;

use \InfobipSDK\DTOs\{ExternalTenDlcCampaign, TenDlcCampaign, TollFreeCampaign};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    #[Discriminator('type', ['EXTERNAL_TEN_DIGIT_LONG_CODE' => ExternalTenDlcCampaign::class, 'TEN_DIGIT_LONG_CODE' => TenDlcCampaign::class, 'TOLL_FREE_NUMBER' => TollFreeCampaign::class])]
    protected ExternalTenDlcCampaign|TenDlcCampaign|TollFreeCampaign $type;
}
