<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{BatchUpdateResult2Errors, BatchUpdateResult2Query};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchUpdateResult2 extends DTO
{
    public BatchUpdateResult2Errors $errors;

    public BatchUpdateResult2Query $query;

    #[Format('int32')]
    public int $status;
}
