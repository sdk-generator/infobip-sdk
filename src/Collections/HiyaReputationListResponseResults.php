<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PublicReputation;
use \TypedArray\TypedCollection;

final class HiyaReputationListResponseResults extends TypedCollection
{
    protected PublicReputation $type;
}
