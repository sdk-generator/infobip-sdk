<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7GetApiKeysResponseApiKeys;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7GetApiKeysResponse extends DTO
{
    public Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7GetApiKeysResponseApiKeys $apiKeys;

    #[Required]
    public Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7PagingResponse $paging;
}
