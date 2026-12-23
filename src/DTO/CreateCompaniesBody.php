<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchCreateRequestCompanies;
use \SDKRuntime\Models\DTO;

final class CreateCompaniesBody extends DTO
{
    public BatchCreateRequestCompanies $companies;
}
