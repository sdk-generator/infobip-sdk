<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FailoverDestinationPair;
use \TypedArray\TypedCollection;

final class NonMsisdnSmsFailoverDestinationMatching extends TypedCollection
{
    protected FailoverDestinationPair $type;
}
