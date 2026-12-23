<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchCreateRequestCompanies;
use \SDKRuntime\Models\DTO;

final class BatchCreateRequest extends DTO
{
    public BatchCreateRequestCompanies $companies;
}
