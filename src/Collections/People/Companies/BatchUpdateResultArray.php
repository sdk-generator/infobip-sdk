<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Companies;

use \InfobipSDK\DTOs\People\Companies\BatchUpdateResult;
use \TypedArray\TypedCollection;

final class BatchUpdateResultArray extends TypedCollection
{
    protected BatchUpdateResult $type;
}
