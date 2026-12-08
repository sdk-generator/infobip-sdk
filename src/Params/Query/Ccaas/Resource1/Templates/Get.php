<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Resource1\Templates;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'channel' => 'channel',
            'contentType' => 'contentType',
            'createdAfter' => 'createdAfter',
            'createdBefore' => 'createdBefore',
            'language' => 'language',
            'updatedAfter' => 'updatedAfter',
            'updatedBefore' => 'updatedBefore',
        ],
    ];

    public ?\InfobipSDK\Enums\Ccaas\Resource1\Templates\Get\Query\QueryChannelEnum $channel;
    public ?\InfobipSDK\Enums\E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2\ContentType $contentType;
    public ?string $createdAfter;
    public ?string $createdBefore;
    public ?\InfobipSDK\Enums\Ccaas\Resource1\Templates\Get\Query\QueryLanguageEnum $language;
    public ?string $updatedAfter;
    public ?string $updatedBefore;

    public function __construct(\InfobipSDK\Enums\Ccaas\Resource1\Templates\Get\Query\QueryChannelEnum|null|\SDKGenerator\Runtime\Omitted $channel = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2\ContentType|null|\SDKGenerator\Runtime\Omitted $contentType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdBefore = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\Ccaas\Resource1\Templates\Get\Query\QueryLanguageEnum|null|\SDKGenerator\Runtime\Omitted $language = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updatedAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updatedBefore = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($channel !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->channel = $channel;
        }
        if ($contentType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->contentType = $contentType;
        }
        if ($createdAfter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdAfter = $createdAfter;
        }
        if ($createdBefore !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdBefore = $createdBefore;
        }
        if ($language !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->language = $language;
        }
        if ($updatedAfter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->updatedAfter = $updatedAfter;
        }
        if ($updatedBefore !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->updatedBefore = $updatedBefore;
        }
        $this->validateLevel('request');
    }
}
