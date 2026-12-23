<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FailoverDestinationPair;
use \TypedArray\TypedCollection;

final class NonMsisdnSmsFailover6DestinationMatching extends TypedCollection
{
    protected FailoverDestinationPair $type;
}
