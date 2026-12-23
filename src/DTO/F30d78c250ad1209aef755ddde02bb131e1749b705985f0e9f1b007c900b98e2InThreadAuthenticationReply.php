<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InThreadAuthenticationStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InThreadAuthenticationReply extends DTO
{
    public string $businessScopedPasskeyHash;

    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InThreadAuthenticationStatus $status;
}
