<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch;

use \InfobipSDK\Collections\BatchDeleteRequestCompanies;
use \SDKRuntime\Models\DTO;

final class Delete extends DTO
{
    public BatchDeleteRequestCompanies $companies;
}
