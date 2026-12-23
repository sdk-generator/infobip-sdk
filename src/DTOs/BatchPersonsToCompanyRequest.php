<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchPersonsToCompanyRequestPeople;
use \SDKRuntime\Models\DTO;

final class BatchPersonsToCompanyRequest extends DTO
{
    public BatchPersonsToCompanyRequestPeople $people;
}
