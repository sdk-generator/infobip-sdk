<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Calls\Resource1\Dialogs\ParentCall\ByParentCallId\ChildCall;

final class ByChildCallId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'childCallId',
        'parentCallId',
    ];

    public string $childCallId;
    public string $parentCallId;

    public function __construct(string $childCallId, string $parentCallId)
    {
        $this->childCallId = $childCallId;
        $this->parentCallId = $parentCallId;
        $this->validateLevel('request');
    }
}
