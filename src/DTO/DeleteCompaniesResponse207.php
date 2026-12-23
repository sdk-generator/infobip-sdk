<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchDeleteResponseResults;
use \SDKRuntime\Models\DTO;

final class DeleteCompaniesResponse207 extends DTO
{
    public BatchDeleteResponseResults $results;
}
