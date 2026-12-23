<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class SearchVoiceIvrRecordedFilesQuery extends QueryParams
{
    public string $messageId;

    public string $number;

    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $pageSize;
}
