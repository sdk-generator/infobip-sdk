<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\UpsertOperationStatusV3;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class UpsertSuccessResult extends DTO
{
    #[Required]
    public int $id;

    #[Required, Format('int32')]
    public int $index;

    public UpsertOperationStatusV3 $status;
}
