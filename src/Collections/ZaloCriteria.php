<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ApplicationEntityPair;
use \TypedArray\TypedCollection;

final class ZaloCriteria extends TypedCollection
{
    protected ApplicationEntityPair $type;
}
