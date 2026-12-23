<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\RecordingLocation2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class DeleteMarkupRecordingQuery extends QueryParams
{
    public RecordingLocation2 $location;

    #[Required]
    public string $markupRecordingId;
}
