<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchCreateResultErrors;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchCreateResult extends DTO
{
    public BatchCreateResultErrors $errors;

    public int $id;

    #[Format('int32')]
    public int $index;

    #[Format('int32')]
    public int $status;
}
