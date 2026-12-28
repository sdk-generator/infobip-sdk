<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Calls\Resource1\Files\Get\FileArray;
use \SDKRuntime\Models\DTO;

final class FilePage extends DTO
{
    public KnowledgeBasePageInfo $paging;

    public FileArray $results;
}
