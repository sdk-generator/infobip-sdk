<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Catalogs\Resource1\Catalogs\ByCatalogId\Fields;

final class ByFieldId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'catalogId',
        'fieldId',
    ];

    public int $catalogId;
    public string $fieldId;

    public function __construct(int $catalogId, string $fieldId)
    {
        $this->catalogId = $catalogId;
        $this->fieldId = $fieldId;
        $this->validateLevel('request');
    }
}
