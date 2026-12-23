<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchDeleteRequestCompanies;
use \SDKRuntime\Models\DTO;

final class DeleteCompaniesBody extends DTO
{
    public BatchDeleteRequestCompanies $companies;
}
