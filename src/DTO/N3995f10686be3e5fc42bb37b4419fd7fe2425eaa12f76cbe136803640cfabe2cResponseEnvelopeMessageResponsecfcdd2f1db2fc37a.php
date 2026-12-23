<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cResponseEnvelopeMessageResponse0b9e7b7bc71f8d08;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cResponseEnvelopeMessageResponsecfcdd2f1db2fc37a extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cResponseEnvelopeMessageResponse0b9e7b7bc71f8d08 $messages;
}
