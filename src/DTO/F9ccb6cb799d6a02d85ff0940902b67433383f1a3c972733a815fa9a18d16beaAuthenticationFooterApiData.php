<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationFooterApiData extends DTO
{
    #[Format('int32'), Range(min: 1, max: 90)]
    public int $codeExpirationMinutes;
}
