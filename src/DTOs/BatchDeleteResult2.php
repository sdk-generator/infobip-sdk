<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchDeleteResult2Errors;
use \InfobipSDK\DTOs\BatchDeleteResult2\Query;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchDeleteResult2 extends DTO
{
    public BatchDeleteResult2Errors $errors;

    public Query $query;

    #[Format('int32')]
    public int $status;
}
