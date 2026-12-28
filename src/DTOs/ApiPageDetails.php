<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ApiPageDetails extends DTO
{
    #[Required, Format('int32')]
    public int $page;

    #[Required, Format('int32')]
    public int $size;
}
