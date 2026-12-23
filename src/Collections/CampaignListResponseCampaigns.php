<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Campaign;
use \TypedArray\TypedCollection;

final class CampaignListResponseCampaigns extends TypedCollection
{
    protected Campaign $type;
}
