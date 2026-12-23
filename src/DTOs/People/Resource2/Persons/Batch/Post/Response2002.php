<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Batch\Post;

use \InfobipSDK\Collections\BatchCreateResponse2Results;
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    public BatchCreateResponse2Results $results;
}
