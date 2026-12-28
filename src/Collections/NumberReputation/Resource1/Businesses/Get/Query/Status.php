<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\NumberReputation\Resource1\Businesses\Get\Query;

use \InfobipSDK\Enums\PublicHiyaBusinessStatus;
use \TypedArray\TypedCollection;

final class Status extends TypedCollection
{
    protected PublicHiyaBusinessStatus $type;
}
