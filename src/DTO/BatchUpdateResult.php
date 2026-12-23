<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchUpdateResultErrors;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchUpdateResult extends DTO
{
    public BatchUpdateResultErrors $errors;

    public bool $isModified;

    public BatchUpdateResultQuery $query;

    #[Format('int32')]
    public int $status;
}
