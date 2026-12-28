<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Rcs\Resource1\Senders\BySender\Templates;

use \InfobipSDK\Enums\RcsTemplateApiStatus;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public RcsTemplateApiStatus $status;
}
