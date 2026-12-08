<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Voice\Resource2\Recording\Metadata;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'callId' => 'callId',
            'conferenceId' => 'conferenceId',
            'conversationId' => 'conversationId',
            'deletedAtFrom' => 'deletedAtFrom',
            'deletedAtTo' => 'deletedAtTo',
            'deletedBy' => 'deletedBy',
            'direction' => 'direction',
            'durationFrom' => 'durationFrom',
            'durationTo' => 'durationTo',
            'filename' => 'filename',
            'mediaType' => 'mediaType',
            'page' => 'page',
            'participantId' => 'participantId',
            'participantIdentity' => 'participantIdentity',
            'participantName' => 'participantName',
            'participantType' => 'participantType',
            'recordingId' => 'recordingId',
            'size' => 'size',
            'sortBy' => 'sortBy',
            'sortDirection' => 'sortDirection',
            'startedAtFrom' => 'startedAtFrom',
            'startedAtTo' => 'startedAtTo',
            'transferredFrom' => 'transferredFrom',
            'transferredFromQueue' => 'transferredFromQueue',
            'transferredTo' => 'transferredTo',
            'transferredToQueue' => 'transferredToQueue',
        ],
    ];

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 0,
            'format' => 'int32',
        ],
        'size' => [
            'minimum' => 1,
            'maximum' => 999,
            'format' => 'int32',
        ],
    ];

    public ?string $callId;
    public ?string $conferenceId;
    public ?string $conversationId;
    public ?int $deletedAtFrom;
    public ?int $deletedAtTo;
    public ?string $deletedBy;
    public ?string $direction;
    public ?int $durationFrom;
    public ?int $durationTo;
    public ?string $filename;
    public ?string $mediaType;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $participantId;
    public ?string $participantIdentity;
    public ?string $participantName;
    public ?string $participantType;
    public ?string $recordingId;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    public ?string $sortBy;
    public ?\InfobipSDK\Enums\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866\Direction $sortDirection;
    public ?int $startedAtFrom;
    public ?int $startedAtTo;
    public ?string $transferredFrom;
    public ?string $transferredFromQueue;
    public ?string $transferredTo;
    public ?string $transferredToQueue;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $callId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $conferenceId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $conversationId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $deletedAtFrom = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $deletedAtTo = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $deletedBy = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $direction = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $durationFrom = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $durationTo = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $filename = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $mediaType = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $participantId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $participantIdentity = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $participantName = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $participantType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $recordingId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sortBy = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866\Direction|null|\SDKGenerator\Runtime\Omitted $sortDirection = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $startedAtFrom = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $startedAtTo = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $transferredFrom = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $transferredFromQueue = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $transferredTo = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $transferredToQueue = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($callId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callId = $callId;
        }
        if ($conferenceId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->conferenceId = $conferenceId;
        }
        if ($conversationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->conversationId = $conversationId;
        }
        if ($deletedAtFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->deletedAtFrom = $deletedAtFrom;
        }
        if ($deletedAtTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->deletedAtTo = $deletedAtTo;
        }
        if ($deletedBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->deletedBy = $deletedBy;
        }
        if ($direction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->direction = $direction;
        }
        if ($durationFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->durationFrom = $durationFrom;
        }
        if ($durationTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->durationTo = $durationTo;
        }
        if ($filename !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filename = $filename;
        }
        if ($mediaType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->mediaType = $mediaType;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($participantId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->participantId = $participantId;
        }
        if ($participantIdentity !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->participantIdentity = $participantIdentity;
        }
        if ($participantName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->participantName = $participantName;
        }
        if ($participantType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->participantType = $participantType;
        }
        if ($recordingId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->recordingId = $recordingId;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($sortBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sortBy = $sortBy;
        }
        if ($sortDirection !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sortDirection = $sortDirection;
        }
        if ($startedAtFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->startedAtFrom = $startedAtFrom;
        }
        if ($startedAtTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->startedAtTo = $startedAtTo;
        }
        if ($transferredFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->transferredFrom = $transferredFrom;
        }
        if ($transferredFromQueue !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->transferredFromQueue = $transferredFromQueue;
        }
        if ($transferredTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->transferredTo = $transferredTo;
        }
        if ($transferredToQueue !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->transferredToQueue = $transferredToQueue;
        }
        $this->validateLevel('request');
    }
}
