<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchDeleteResult2Errors;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchDeleteResult2 extends DTO
{
    public BatchDeleteResult2Errors $errors;

    public BatchDeleteResult2Query $query;

    #[Format('int32')]
    public int $status;
}
