<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Calls\Resource1\Dialogs\ParentCall\ByParentCallId\ChildCall;

use \SDKRuntime\Request\UriParams;

final class ByChildCallId extends UriParams
{
    public string $childCallId;

    public string $parentCallId;
}
