<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchPersonsToCompanyRequestPeople;
use \SDKRuntime\Models\DTO;

final class BatchRemovePersonsFromCompanyBody extends DTO
{
    public BatchPersonsToCompanyRequestPeople $people;
}
