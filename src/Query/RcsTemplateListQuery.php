<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\RcsTemplateApiStatus;
use \SDKRuntime\Request\QueryParams;

final class RcsTemplateListQuery extends QueryParams
{
    public RcsTemplateApiStatus $status;
}
