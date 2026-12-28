<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApiKeyArray;
use \InfobipSDK\DTOs\GetApiKeysResponse\PagingResponse;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetApiKeysResponse extends DTO
{
    public ApiKeyArray $apiKeys;

    #[Required]
    public PagingResponse $paging;
}
