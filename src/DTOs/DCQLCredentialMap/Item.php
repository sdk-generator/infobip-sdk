<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\DCQLCredentialMap;

use \InfobipSDK\Collections\ClaimArray;
use \InfobipSDK\DTOs\Meta;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ClaimArray $claims;

    public string $format;

    public string $id;

    public Meta $meta;
}
