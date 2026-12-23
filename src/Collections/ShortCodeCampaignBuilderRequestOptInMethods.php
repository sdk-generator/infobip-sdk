<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\CampaignBuilderOptInMethod;
use \TypedArray\TypedCollection;

final class ShortCodeCampaignBuilderRequestOptInMethods extends TypedCollection
{
    protected CampaignBuilderOptInMethod $type;
}
