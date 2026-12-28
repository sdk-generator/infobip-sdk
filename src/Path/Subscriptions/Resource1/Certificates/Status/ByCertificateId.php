<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Subscriptions\Resource1\Certificates\Status;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByCertificateId extends UriParams
{
    #[Length(min: 1, max: 255)]
    public string $certificateId;
}
