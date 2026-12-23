<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApplicationEntityPair;
use \TypedArray\TypedCollection;

final class CustomerEngagementCriteria extends TypedCollection
{
    protected ApplicationEntityPair $type;
}
