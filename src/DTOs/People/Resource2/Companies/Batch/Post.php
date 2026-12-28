<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch;

use \InfobipSDK\Collections\IamCompanyV2Array;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public IamCompanyV2Array $companies;
}
