<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Companies;

use \InfobipSDK\Collections\BatchOperationErrorArray;
use \InfobipSDK\Collections\People\Companies\BatchUpdateResult\Query;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchUpdateResult extends DTO
{
    public BatchOperationErrorArray $errors;

    public Query $query;

    #[Format('int32')]
    public int $status;
}
