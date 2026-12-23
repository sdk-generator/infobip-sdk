<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742LogResponseLogPushOutboundContentResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742LogResponseLogPushOutboundContent extends DTO
{
    #[ResponseOnly]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742CursorPageInfo $cursor;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742LogResponseLogPushOutboundContentResults $results;
}
