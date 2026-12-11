<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\NumberRegistration\Resource1\Brands\ByBrandId\Vets\ByVetId;

final class Report extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'brandId',
        'vetId',
    ];

    public string $brandId;
    public string $vetId;

    public function __construct(string $brandId, string $vetId)
    {
        $this->brandId = $brandId;
        $this->vetId = $vetId;
        $this->validateLevel('request');
    }
}
