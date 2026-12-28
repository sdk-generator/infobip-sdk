<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ClaimArray;
use \SDKRuntime\Models\DTO;

final class DcqlCredentialPerCarrierDtoResponse extends DTO
{
    public ClaimArray $claims;

    public string $format;

    public string $id;

    public Meta $meta;
}
