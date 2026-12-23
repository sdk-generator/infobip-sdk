<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ResponseEnvelopeMessageResponseM40309bcaf6f1ecac;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ResponseEnvelopeMessageResponseMbe2469fe31dac4e5 extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ResponseEnvelopeMessageResponseM40309bcaf6f1ecac $messages;
}
