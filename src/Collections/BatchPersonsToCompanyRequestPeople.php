<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PersonsToCompanyEntry;
use \TypedArray\TypedCollection;

final class BatchPersonsToCompanyRequestPeople extends TypedCollection
{
    protected PersonsToCompanyEntry $type;
}
