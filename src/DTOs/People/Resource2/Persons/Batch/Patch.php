<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Batch;

use \InfobipSDK\Collections\BatchPeopleUpdateBodyPeople;
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public BatchPeopleUpdateBodyPeople $people;
}
