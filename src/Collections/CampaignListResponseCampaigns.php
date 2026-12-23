<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Campaign;
use \TypedArray\TypedCollection;

final class CampaignListResponseCampaigns extends TypedCollection
{
    protected Campaign $type;
}
