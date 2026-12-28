<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Persons;

use \InfobipSDK\Collections\BatchOperationErrorArray;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchCreateResult extends DTO
{
    public BatchOperationErrorArray $errors;

    #[Format('int32')]
    public int $index;

    #[Format('int32')]
    public int $status;
}
