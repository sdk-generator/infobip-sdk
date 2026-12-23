<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ResponseEnvelopeMessageResponse927bd69b00896041;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ResponseEnvelopeMessageResponse50f12ab132d359bb extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ResponseEnvelopeMessageResponse927bd69b00896041 $messages;
}
