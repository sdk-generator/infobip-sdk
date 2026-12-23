<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ResponseEnvelopeMessageResponsea376ec6d3a9553dc;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ResponseEnvelopeMessageResponse56ac8f32454aa5b2 extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ResponseEnvelopeMessageResponsea376ec6d3a9553dc $messages;
}
