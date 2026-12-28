<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\NumberReputation\Resource1\Businesses\ByBusinessId\Numbers\Get\Query;

use \InfobipSDK\Enums\PublicHiyaReputationAvailability;
use \TypedArray\TypedCollection;

final class ReputationAvailable extends TypedCollection
{
    protected PublicHiyaReputationAvailability $type;
}
