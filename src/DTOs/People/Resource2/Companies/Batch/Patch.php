<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch;

use \InfobipSDK\Collections\People\Resource2\Companies\Batch\Patch\Companies;
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public Companies $companies;
}
