<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchDeleteRequestCompanies;
use \SDKRuntime\Models\DTO;

final class BatchDeleteRequest extends DTO
{
    public BatchDeleteRequestCompanies $companies;
}
