<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogResponseSmsLogSmsMessageContentResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogResponseSmsLogSmsMessageContent extends DTO
{
    #[ResponseOnly]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630CursorPageInfo $cursor;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogResponseSmsLogSmsMessageContentResults $results;
}
