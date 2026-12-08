<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Markuplanguage\Resource1\Recordings;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'markupRecordingId',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'location' => 'location',
            'markupRecordingId' => 'markupRecordingId',
        ],
    ];

    public ?\InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\RecordingLocation $location;
    public string $markupRecordingId;

    public function __construct(string $markupRecordingId, \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\RecordingLocation|null|\SDKGenerator\Runtime\Omitted $location = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($location !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->location = $location;
        }
        $this->markupRecordingId = $markupRecordingId;
        $this->validateLevel('request');
    }
}
