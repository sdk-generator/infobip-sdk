<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApiFormListDtoForms;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ApiFormListDto extends DTO
{
    #[Required]
    public ApiFormListDtoForms $forms;

    #[Format('int32')]
    public int $limit;

    #[Format('int32')]
    public int $offset;

    public int $total;
}
