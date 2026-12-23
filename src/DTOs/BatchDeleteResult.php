<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{BatchDeleteResultErrors, BatchDeleteResultQuery};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BatchDeleteResult extends DTO
{
    public BatchDeleteResultErrors $errors;

    public BatchDeleteResultQuery $query;

    #[Format('int32')]
    public int $status;
}
