<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class CertificateIdPath extends UriParams
{
    #[Required, Length(min: 1, max: 255)]
    public string $certificateId;
}
