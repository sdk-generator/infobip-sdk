<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchCreateResult2Errors;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchCreateResult2 extends DTO
{
    public BatchCreateResult2Errors $errors;

    #[Format('int32')]
    public int $index;

    #[Format('int32')]
    public int $status;
}
