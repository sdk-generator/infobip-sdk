<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IamCompanyV2;
use \TypedArray\TypedCollection;

final class BatchCreateRequestCompanies extends TypedCollection
{
    protected IamCompanyV2 $type;
}
