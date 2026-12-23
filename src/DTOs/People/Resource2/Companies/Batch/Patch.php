<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch;

use \InfobipSDK\Collections\UpdateCompaniesBodyCompanies;
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public UpdateCompaniesBodyCompanies $companies;
}
