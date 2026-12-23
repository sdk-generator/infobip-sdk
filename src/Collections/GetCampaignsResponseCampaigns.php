<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\GetCampaignResponse;
use \TypedArray\TypedCollection;

final class GetCampaignsResponseCampaigns extends TypedCollection
{
    protected GetCampaignResponse $type;
}
