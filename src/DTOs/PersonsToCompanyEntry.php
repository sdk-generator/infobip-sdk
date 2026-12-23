<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\PersonsToCompanyEntry\Query;
use \SDKRuntime\Models\DTO;

final class PersonsToCompanyEntry extends DTO
{
    public Query $query;
}
