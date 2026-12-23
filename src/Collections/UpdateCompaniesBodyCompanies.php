<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Patch\Companies\Item;
use \TypedArray\TypedCollection;

final class UpdateCompaniesBodyCompanies extends TypedCollection
{
    protected Item $type;
}
