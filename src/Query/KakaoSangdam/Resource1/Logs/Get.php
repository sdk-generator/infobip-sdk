<?php
declare(strict_types=1);

namespace InfobipSDK\Query\KakaoSangdam\Resource1\Logs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\MessageGeneralStatus;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $applicationId;

    public Strings $bulkId;

    public Strings $campaignReferenceId;

    public string $cursor;

    public string $destination;

    public string $entityId;

    public MessageGeneralStatus $generalStatus;

    #[Format('int32'), Range(max: 1000)]
    public int $limit;

    public Strings $messageId;

    public string $sender;

    public string $sentSince;

    public string $sentUntil;

    public bool $useCursor;
}
