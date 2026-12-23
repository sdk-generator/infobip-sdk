<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Claim;
use \TypedArray\TypedCollection;

final class DcqlCredentialPerCarrierDtoResponseClaims extends TypedCollection
{
    protected Claim $type;
}
