<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\TenDlcCampaignBuilderRequest;

use \InfobipSDK\Enums\CampaignBuilderCampaignAttributes;
use \TypedArray\TypedCollection;

final class CampaignAttributes extends TypedCollection
{
    protected CampaignBuilderCampaignAttributes $type;
}
