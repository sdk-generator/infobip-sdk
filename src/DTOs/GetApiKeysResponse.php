<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GetApiKeysResponseApiKeys;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetApiKeysResponse extends DTO
{
    public GetApiKeysResponseApiKeys $apiKeys;

    #[Required]
    public PagingResponse2 $paging;
}
