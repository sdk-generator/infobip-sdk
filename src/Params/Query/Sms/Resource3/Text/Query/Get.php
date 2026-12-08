<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Sms\Resource3\Text\Query;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'text',
        'to',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'bulkId' => 'bulkId',
            'callbackData' => 'callbackData',
            'flash' => 'flash',
            'from' => 'from',
            'includeSmsCountInResponse' => 'includeSmsCountInResponse',
            'indiaDltContentTemplateId' => 'indiaDltContentTemplateId',
            'indiaDltPrincipalEntityId' => 'indiaDltPrincipalEntityId',
            'indiaDltTelemarketerId' => 'indiaDltTelemarketerId',
            'intermediateReport' => 'intermediateReport',
            'languageCode' => 'languageCode',
            'notifyContentType' => 'notifyContentType',
            'notifyUrl' => 'notifyUrl',
            'sendAt' => 'sendAt',
            'southKoreaResellerCode' => 'southKoreaResellerCode',
            'southKoreaTitle' => 'southKoreaTitle',
            'text' => 'text',
            'to' => 'to',
            'trackingType' => 'trackingType',
            'trackingUrl' => 'trackingUrl',
            'transliteration' => 'transliteration',
            'turkeyIysBrandCode' => 'turkeyIysBrandCode',
            'turkeyIysRecipientType' => 'turkeyIysRecipientType',
            'validityPeriod' => 'validityPeriod',
        ],
    ];

    protected const array SERIALIZATION = [
        'to' => 'multi',
    ];

    protected const array VALIDATION = [
        'bulkId' => [
            'minLength' => 0,
            'maxLength' => 100,
        ],
        'callbackData' => [
            'minLength' => 0,
            'maxLength' => 4000,
        ],
        'southKoreaResellerCode' => [
            'format' => 'int32',
        ],
        'southKoreaTitle' => [
            'minLength' => 0,
            'maxLength' => 66,
        ],
        'text' => [
            'minLength' => 1,
        ],
        'to' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'turkeyIysBrandCode' => [
            'format' => 'int32',
        ],
        'validityPeriod' => [
            'format' => 'int32',
        ],
    ];

    public ?string $bulkId {
        set {
            $this->assigning('bulkId', $value);
            $this->bulkId = $value;
        }
    }
    public ?string $callbackData {
        set {
            $this->assigning('callbackData', $value);
            $this->callbackData = $value;
        }
    }
    public ?bool $flash;
    public ?string $from;
    public ?bool $includeSmsCountInResponse;
    public ?string $indiaDltContentTemplateId;
    public ?string $indiaDltPrincipalEntityId;
    public ?string $indiaDltTelemarketerId;
    public ?bool $intermediateReport;
    public ?string $languageCode;
    public ?string $notifyContentType;
    public ?string $notifyUrl;
    public ?string $sendAt;
    public ?int $southKoreaResellerCode {
        set {
            $this->assigning('southKoreaResellerCode', $value);
            $this->southKoreaResellerCode = $value;
        }
    }
    public ?string $southKoreaTitle {
        set {
            $this->assigning('southKoreaTitle', $value);
            $this->southKoreaTitle = $value;
        }
    }
    public string $text {
        set {
            $this->assigning('text', $value);
            $this->text = $value;
        }
    }
    /** @var list<string> */
    public array $to;
    public ?string $trackingType;
    public ?string $trackingUrl;
    public ?string $transliteration;
    public ?int $turkeyIysBrandCode {
        set {
            $this->assigning('turkeyIysBrandCode', $value);
            $this->turkeyIysBrandCode = $value;
        }
    }
    public ?string $turkeyIysRecipientType;
    public ?int $validityPeriod {
        set {
            $this->assigning('validityPeriod', $value);
            $this->validityPeriod = $value;
        }
    }

    /**
     * @param list<string> $to
     */
    public function __construct(string $text, array $to, string|null|\SDKGenerator\Runtime\Omitted $bulkId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $callbackData = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $flash = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $from = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $includeSmsCountInResponse = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $indiaDltContentTemplateId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $indiaDltPrincipalEntityId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $indiaDltTelemarketerId = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $intermediateReport = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $languageCode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $notifyContentType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $notifyUrl = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sendAt = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $southKoreaResellerCode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $southKoreaTitle = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $trackingType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $trackingUrl = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $transliteration = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $turkeyIysBrandCode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $turkeyIysRecipientType = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $validityPeriod = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($bulkId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->bulkId = $bulkId;
        }
        if ($callbackData !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callbackData = $callbackData;
        }
        if ($flash !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->flash = $flash;
        }
        if ($from !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->from = $from;
        }
        if ($includeSmsCountInResponse !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeSmsCountInResponse = $includeSmsCountInResponse;
        }
        if ($indiaDltContentTemplateId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->indiaDltContentTemplateId = $indiaDltContentTemplateId;
        }
        if ($indiaDltPrincipalEntityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->indiaDltPrincipalEntityId = $indiaDltPrincipalEntityId;
        }
        if ($indiaDltTelemarketerId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->indiaDltTelemarketerId = $indiaDltTelemarketerId;
        }
        if ($intermediateReport !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->intermediateReport = $intermediateReport;
        }
        if ($languageCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->languageCode = $languageCode;
        }
        if ($notifyContentType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->notifyContentType = $notifyContentType;
        }
        if ($notifyUrl !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->notifyUrl = $notifyUrl;
        }
        if ($sendAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sendAt = $sendAt;
        }
        if ($southKoreaResellerCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->southKoreaResellerCode = $southKoreaResellerCode;
        }
        if ($southKoreaTitle !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->southKoreaTitle = $southKoreaTitle;
        }
        $this->text = $text;
        $this->to = $to;
        if ($trackingType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->trackingType = $trackingType;
        }
        if ($trackingUrl !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->trackingUrl = $trackingUrl;
        }
        if ($transliteration !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->transliteration = $transliteration;
        }
        if ($turkeyIysBrandCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->turkeyIysBrandCode = $turkeyIysBrandCode;
        }
        if ($turkeyIysRecipientType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->turkeyIysRecipientType = $turkeyIysRecipientType;
        }
        if ($validityPeriod !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->validityPeriod = $validityPeriod;
        }
        $this->validateLevel('request');
    }
}
