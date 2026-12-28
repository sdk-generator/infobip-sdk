<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class MergeSuccessResult extends DTO
{
    #[Required]
    public int $id;

    #[Required, Format('int32')]
    public int $index;
}
