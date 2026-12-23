<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchUpdateResultErrors;
use \InfobipSDK\DTOs\BatchUpdateResult\Query;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchUpdateResult extends DTO
{
    public BatchUpdateResultErrors $errors;

    public bool $isModified;

    public Query $query;

    #[Format('int32')]
    public int $status;
}
