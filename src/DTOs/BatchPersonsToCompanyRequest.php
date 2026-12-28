<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PersonsToCompanyEntryArray;
use \SDKRuntime\Models\DTO;

final class BatchPersonsToCompanyRequest extends DTO
{
    public PersonsToCompanyEntryArray $people;
}
