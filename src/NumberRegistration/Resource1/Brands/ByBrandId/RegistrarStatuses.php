<?php

declare(strict_types=1);

namespace InfobipSDK\NumberRegistration\Resource1\Brands\ByBrandId;

final class RegistrarStatuses extends \InfobipSDK\InfobipOpenAPISpecificationSDK
{
    /** GET /number-registration/1/brands/{brandId}/registrar-statuses [operationId: get-brand-registrar-statuses] */
    /**
     * Get Brand Registrar Statuses
     *
     * Retrieves status of a registered brand for each registrar.
     */
    public static function get(string $brandId): \InfobipSDK\Collections\N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a\BrandStatusArray
    {
        return self::client()->resource(\InfobipSDK\Resources\NumberRegistration\Resource1\Brands\ByBrandId\RegistrarStatuses::class)->get($brandId);
    }
}
