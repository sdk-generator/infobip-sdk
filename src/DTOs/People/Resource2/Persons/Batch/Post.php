<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Batch;

use \InfobipSDK\Collections\BatchCreateRequest\IamPersonV2Array;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public IamPersonV2Array $people;
}
