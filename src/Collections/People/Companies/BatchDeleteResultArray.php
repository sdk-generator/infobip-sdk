<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Companies;

use \InfobipSDK\DTOs\People\Companies\BatchDeleteResult;
use \TypedArray\TypedCollection;

final class BatchDeleteResultArray extends TypedCollection
{
    protected BatchDeleteResult $type;
}
