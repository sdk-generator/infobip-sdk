<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch\Post;

use \InfobipSDK\Collections\BatchOperationErrorArray;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchCreateResult extends DTO
{
    public BatchOperationErrorArray $errors;

    public int $id;

    #[Format('int32')]
    public int $index;

    #[Format('int32')]
    public int $status;
}
