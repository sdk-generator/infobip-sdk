<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Batch\Post;

use \InfobipSDK\Collections\People\Resource2\Persons\Get\IamPersonV2Array;
use \SDKRuntime\Models\DTO;

final class BatchCreateRequest extends DTO
{
    public IamPersonV2Array $people;
}
