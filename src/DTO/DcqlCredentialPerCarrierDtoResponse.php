<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\DcqlCredentialPerCarrierDtoResponseClaims;
use \SDKRuntime\Models\DTO;

final class DcqlCredentialPerCarrierDtoResponse extends DTO
{
    public DcqlCredentialPerCarrierDtoResponseClaims $claims;

    public string $format;

    public string $id;

    public Meta $meta;
}
