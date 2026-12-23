<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FilePageResults;
use \SDKRuntime\Models\DTO;

final class FilePage extends DTO
{
    public PageInfo $paging;

    public FilePageResults $results;
}
