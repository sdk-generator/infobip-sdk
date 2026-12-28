<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ShortCodeCampaignBuilderRequest;

use \InfobipSDK\Enums\PromotionMethodType;
use \TypedArray\TypedCollection;

final class CtaMethods extends TypedCollection
{
    protected PromotionMethodType $type;
}
