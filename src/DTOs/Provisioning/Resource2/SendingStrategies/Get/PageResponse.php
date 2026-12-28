<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Provisioning\Resource2\SendingStrategies\Get;

use \InfobipSDK\Collections\SssV2Array;
use \InfobipSDK\DTOs\KnowledgeBasePageInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageResponse extends DTO
{
    #[Required]
    public KnowledgeBasePageInfo $paging;

    #[Required]
    public SssV2Array $results;
}
