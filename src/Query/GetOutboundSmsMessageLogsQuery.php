<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\MessageGeneralStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetOutboundSmsMessageLogsQuery extends QueryParams
{
    public string $applicationId;

    public Strings $bulkId;

    public Strings $campaignReferenceId;

    public string $entityId;

    public string $from;

    public MessageGeneralStatus $generalStatus;

    #[Format('int32')]
    public int $limit;

    public string $mcc;

    public Strings $messageId;

    public string $mnc;

    public string $sentSince;

    public string $sentUntil;

    public string $to;
}
