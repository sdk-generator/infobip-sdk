<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch\Post;

use \InfobipSDK\Collections\BatchCreateResponseResults;
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    public BatchCreateResponseResults $results;
}
