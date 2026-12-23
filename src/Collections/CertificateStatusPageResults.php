<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CertificateStatusResponse;
use \TypedArray\TypedCollection;

final class CertificateStatusPageResults extends TypedCollection
{
    protected CertificateStatusResponse $type;
}
