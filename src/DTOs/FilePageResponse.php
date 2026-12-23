<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FilePageResponseResults;
use \SDKRuntime\Models\DTO;

final class FilePageResponse extends DTO
{
    public PageInfo6 $pageInfo;

    public FilePageResponseResults $results;
}
