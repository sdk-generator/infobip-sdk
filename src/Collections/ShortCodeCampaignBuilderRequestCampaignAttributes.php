<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\CampaignBuilderCampaignAttributes;
use \TypedArray\TypedCollection;

final class ShortCodeCampaignBuilderRequestCampaignAttributes extends TypedCollection
{
    protected CampaignBuilderCampaignAttributes $type;
}
