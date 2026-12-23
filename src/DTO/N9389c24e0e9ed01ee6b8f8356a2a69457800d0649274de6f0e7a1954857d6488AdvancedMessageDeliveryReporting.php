<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488AdvancedMessageDeliveryReporting extends DTO
{
    public bool $intermediateReport;

    public bool $notify;

    public bool $receiveTriggeredFailoverReports;

    public string $url;
}
