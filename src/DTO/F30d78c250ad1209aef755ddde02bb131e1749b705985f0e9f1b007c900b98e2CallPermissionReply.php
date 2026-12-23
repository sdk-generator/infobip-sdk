<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallResponseType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2CallPermissionReply extends DTO
{
    public string $expirationTimestamp;

    #[Required]
    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallResponseType $response;
}
