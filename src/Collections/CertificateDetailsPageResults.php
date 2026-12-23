<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CertificateDetailsResponse;
use \TypedArray\TypedCollection;

final class CertificateDetailsPageResults extends TypedCollection
{
    protected CertificateDetailsResponse $type;
}
