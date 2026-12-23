<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateLimitedTimeOfferContent extends DTO
{
    #[Required, Pattern('\\d{4}-((0[1,3-9]|1[0-2])-(0[1-9]|[12]\\d|3[01])|02-(0[1-9]|[12]\\d))T([01]\\d|2[0-3]):([0-5]\\d|60):([0-5]\\d|60).\\d{3}(Z|([+-]\\d{2}:?\\d{2}))')]
    public string $expirationTime;
}
