<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1Paging extends DTO
{
    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $size;

    #[Format('int32')]
    public int $totalPages;

    #[Format('int32')]
    public int $totalResults;
}
