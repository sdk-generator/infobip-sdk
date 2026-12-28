<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch\Post;

use \InfobipSDK\Collections\People\Resource2\Companies\Batch\Post\BatchCreateResultArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public BatchCreateResultArray $results;
}
