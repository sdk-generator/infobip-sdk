<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FailoverDestinationPair;
use \TypedArray\TypedCollection;

final class NonMsisdnSmsFailover3DestinationMatching extends TypedCollection
{
    protected FailoverDestinationPair $type;
}
