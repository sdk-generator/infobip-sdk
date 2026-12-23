<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\IamCompanyV2;
use \TypedArray\TypedCollection;

final class CompaniesResponseCompanies extends TypedCollection
{
    protected IamCompanyV2 $type;
}
