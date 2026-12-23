<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aIpCoreGeneralStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetOutboundSmsMessageLogsQuery extends QueryParams
{
    public string $applicationId;

    public Strings $bulkId;

    public Strings $campaignReferenceId;

    public string $entityId;

    public string $from;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aIpCoreGeneralStatus $generalStatus;

    #[Format('int32')]
    public int $limit;

    public string $mcc;

    public Strings $messageId;

    public string $mnc;

    public string $sentSince;

    public string $sentUntil;

    public string $to;
}
