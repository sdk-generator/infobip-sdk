<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\UpdateCompaniesBodyCompanies;
use \SDKRuntime\Models\DTO;

final class UpdateCompaniesBody extends DTO
{
    public UpdateCompaniesBodyCompanies $companies;
}
