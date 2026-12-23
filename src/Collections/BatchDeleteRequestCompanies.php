<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BatchDeleteEntry;
use \TypedArray\TypedCollection;

final class BatchDeleteRequestCompanies extends TypedCollection
{
    protected BatchDeleteEntry $type;
}
