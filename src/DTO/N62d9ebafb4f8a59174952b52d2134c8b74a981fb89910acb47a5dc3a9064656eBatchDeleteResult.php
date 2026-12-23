<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N62d9ebafb4f8a59174952b52d2134c8b74a981fb89910acb47a5dc3a9064656eBatchDeleteResultErrors,
    N62d9ebafb4f8a59174952b52d2134c8b74a981fb89910acb47a5dc3a9064656eBatchDeleteResultQuery
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N62d9ebafb4f8a59174952b52d2134c8b74a981fb89910acb47a5dc3a9064656eBatchDeleteResult extends DTO
{
    public N62d9ebafb4f8a59174952b52d2134c8b74a981fb89910acb47a5dc3a9064656eBatchDeleteResultErrors $errors;

    public N62d9ebafb4f8a59174952b52d2134c8b74a981fb89910acb47a5dc3a9064656eBatchDeleteResultQuery $query;

    #[Format('int32')]
    public int $status;
}
