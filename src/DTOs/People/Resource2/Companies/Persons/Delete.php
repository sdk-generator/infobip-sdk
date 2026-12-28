<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Persons;

use \InfobipSDK\Collections\PersonsToCompanyEntryArray;
use \SDKRuntime\Models\DTO;

final class Delete extends DTO
{
    public PersonsToCompanyEntryArray $people;
}
