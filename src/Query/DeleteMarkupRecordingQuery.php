<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingLocation;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class DeleteMarkupRecordingQuery extends QueryParams
{
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingLocation $location;

    #[Required]
    public string $markupRecordingId;
}
