<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cAdvancedMessageDeliveryReporting extends DTO
{
    public bool $intermediateReport;

    public bool $notify;

    public bool $receiveTriggeredFailoverReports;

    public string $url;
}
