<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebPaging extends DTO
{
    #[Required, Format('int32')]
    public int $page;

    #[Required, Format('int32')]
    public int $size;

    #[Required, Format('int32')]
    public int $totalPages;

    #[Required]
    public int $totalResults;
}
