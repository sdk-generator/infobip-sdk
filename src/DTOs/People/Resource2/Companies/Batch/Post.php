<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch;

use \InfobipSDK\Collections\BatchCreateRequestCompanies;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public BatchCreateRequestCompanies $companies;
}
