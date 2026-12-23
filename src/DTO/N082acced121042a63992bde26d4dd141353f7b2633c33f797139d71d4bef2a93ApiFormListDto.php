<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ApiFormListDtoForms;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ApiFormListDto extends DTO
{
    #[Required]
    public N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ApiFormListDtoForms $forms;

    #[Format('int32')]
    public int $limit;

    #[Format('int32')]
    public int $offset;

    public int $total;
}
