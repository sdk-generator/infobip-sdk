<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\FilePageResponseResults;
use \SDKRuntime\Models\DTO;

final class FilePageResponse extends DTO
{
    public PageInfo6 $pageInfo;

    public FilePageResponseResults $results;
}
