<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BatchDeleteEntry2;
use \TypedArray\TypedCollection;

final class BatchDeleteRequest2People extends TypedCollection
{
    protected BatchDeleteEntry2 $type;
}
