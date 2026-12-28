<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Companies;

use \InfobipSDK\DTOs\People\Companies\BatchCreateResult;
use \TypedArray\TypedCollection;

final class BatchCreateResultArray extends TypedCollection
{
    protected BatchCreateResult $type;
}
