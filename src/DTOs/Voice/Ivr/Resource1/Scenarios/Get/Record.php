<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\Ivr\Resource1\Scenarios\Get;

use \InfobipSDK\DTOs\RecordOptions;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Record extends DTO
{
    #[Format('int32')]
    public int $actionId;

    public RecordOptions $options;

    #[Required, Format('int32')]
    public int $record;
}
