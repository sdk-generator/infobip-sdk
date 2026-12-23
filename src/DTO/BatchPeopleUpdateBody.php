<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchPeopleUpdateBodyPeople;
use \SDKRuntime\Models\DTO;

final class BatchPeopleUpdateBody extends DTO
{
    public BatchPeopleUpdateBodyPeople $people;
}
