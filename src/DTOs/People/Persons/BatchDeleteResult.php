<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Persons;

use \InfobipSDK\Collections\BatchOperationErrorArray;
use \InfobipSDK\DTOs\People\Persons\BatchDeleteResult\Query;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchDeleteResult extends DTO
{
    public BatchOperationErrorArray $errors;

    public Query $query;

    #[Format('int32')]
    public int $status;
}
