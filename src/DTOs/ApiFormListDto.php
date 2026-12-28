<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApiFormDtoArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ApiFormListDto extends DTO
{
    #[Required]
    public ApiFormDtoArray $forms;

    #[Format('int32')]
    public int $limit;

    #[Format('int32')]
    public int $offset;

    public int $total;
}
