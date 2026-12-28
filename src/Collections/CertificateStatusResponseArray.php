<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CertificateStatusResponse;
use \TypedArray\TypedCollection;

final class CertificateStatusResponseArray extends TypedCollection
{
    protected CertificateStatusResponse $type;
}
