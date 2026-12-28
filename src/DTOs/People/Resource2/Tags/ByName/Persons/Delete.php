<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Tags\ByName\Persons;

use \InfobipSDK\Collections\BatchTagEntryArray;
use \SDKRuntime\Models\DTO;

final class Delete extends DTO
{
    public BatchTagEntryArray $people;
}
