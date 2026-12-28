<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ShortCodeCampaignBuilderRequest;

use \InfobipSDK\Enums\CampaignBuilderCampaignAttributes;
use \TypedArray\TypedCollection;

final class CampaignAttributes extends TypedCollection
{
    protected CampaignBuilderCampaignAttributes $type;
}
