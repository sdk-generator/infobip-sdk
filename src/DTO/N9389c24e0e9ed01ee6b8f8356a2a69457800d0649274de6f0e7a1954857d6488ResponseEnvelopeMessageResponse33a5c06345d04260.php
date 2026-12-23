<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ResponseEnvelopeMessageResponse023e855556b344f0;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ResponseEnvelopeMessageResponse33a5c06345d04260 extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ResponseEnvelopeMessageResponse023e855556b344f0 $messages;
}
