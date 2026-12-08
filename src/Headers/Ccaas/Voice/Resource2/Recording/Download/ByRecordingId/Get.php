<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\Ccaas\Voice\Resource2\Recording\Download\ByRecordingId;

final class Get extends \SDKGenerator\Runtime\Headers
{
    public const array OPERATION_FIELDS = [
        'header' => [
            'Range' => 'Range',
        ],
    ];

    public ?string $Range;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $Range = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Range !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Range = $Range;
        }
        $this->validateLevel('request');
    }
}
