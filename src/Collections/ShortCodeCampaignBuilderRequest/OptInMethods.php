<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ShortCodeCampaignBuilderRequest;

use \InfobipSDK\Enums\CampaignBuilderOptInMethod;
use \TypedArray\TypedCollection;

final class OptInMethods extends TypedCollection
{
    protected CampaignBuilderOptInMethod $type;
}
