<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Tts\Resource3\Bulks\Status;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Put extends QueryParams
{
    #[Required]
    public string $bulkId;
}
