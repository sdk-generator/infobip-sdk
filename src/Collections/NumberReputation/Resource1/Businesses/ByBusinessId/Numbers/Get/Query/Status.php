<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\NumberReputation\Resource1\Businesses\ByBusinessId\Numbers\Get\Query;

use \InfobipSDK\Enums\PublicHiyaPhoneNumberStatus;
use \TypedArray\TypedCollection;

final class Status extends TypedCollection
{
    protected PublicHiyaPhoneNumberStatus $type;
}
