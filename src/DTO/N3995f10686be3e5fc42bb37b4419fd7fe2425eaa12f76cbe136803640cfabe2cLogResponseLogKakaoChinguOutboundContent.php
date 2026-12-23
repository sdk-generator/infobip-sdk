<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cLogResponseLogKakaoChinguOutboundContentResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cLogResponseLogKakaoChinguOutboundContent extends DTO
{
    #[ResponseOnly]
    public N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cCursorPageInfo $cursor;

    public N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cLogResponseLogKakaoChinguOutboundContentResults $results;
}
