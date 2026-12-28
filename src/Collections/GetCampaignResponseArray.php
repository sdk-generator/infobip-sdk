<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\GetCampaignResponse;
use \TypedArray\TypedCollection;

final class GetCampaignResponseArray extends TypedCollection
{
    protected GetCampaignResponse $type;
}
