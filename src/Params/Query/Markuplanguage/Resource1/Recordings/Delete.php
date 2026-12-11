<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Markuplanguage\Resource1\Recordings;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'markupRecordingId',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?\InfobipSDK\Enums\RecordingLocation\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Enum $location;
    public string $markupRecordingId;

    public function __construct(string $markupRecordingId, \InfobipSDK\Enums\RecordingLocation\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Enum|null|\SDKGenerator\Runtime\Omitted $location = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($location !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->location = $location;
        }
        $this->markupRecordingId = $markupRecordingId;
        $this->validateLevel('request');
    }
}
