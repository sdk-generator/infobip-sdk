<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4OttReportResponseResults;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4OttReportResponse extends DTO
{
    public N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4OttReportResponseResults $results;

    #[RequestOnly, Format('int32')]
    public int $messageCount;

    #[RequestOnly, Format('int32')]
    public int $pendingMessageCount;
}
