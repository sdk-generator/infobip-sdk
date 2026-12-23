<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchDeleteRequestCompanies;
use \SDKRuntime\Models\DTO;

final class BatchDeleteRequest extends DTO
{
    public BatchDeleteRequestCompanies $companies;
}
