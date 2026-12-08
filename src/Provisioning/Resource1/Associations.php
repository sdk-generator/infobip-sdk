<?php

declare(strict_types=1);

namespace InfobipSDK\Provisioning\Resource1;

final class Associations extends \InfobipSDK\InfobipOpenAPISpecificationSDK
{
    /** DELETE /provisioning/1/associations [operationId: delete-resource-association] */
    /**
     * Delete resource association
     *
     * Delete a resource association.
     */
    public static function delete(\InfobipSDK\DTOs\N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342b\ResourceAssociationRequest $body): void
    {
        self::client()->resource(\InfobipSDK\Resources\Provisioning\Resource1\Associations::class)->delete($body);
    }

    /** GET /provisioning/1/associations [operationId: get-resource-associations] */
    /**
     * Get resource associations
     *
     * Get a paginated list of resource associations.
     */
    public static function get(?\InfobipSDK\Params\Query\Provisioning\Resource1\Associations\Get $query = null): \InfobipSDK\DTOs\N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342b\PageResourceAssociation
    {
        return self::client()->resource(\InfobipSDK\Resources\Provisioning\Resource1\Associations::class)->get($query);
    }

    /** POST /provisioning/1/associations [operationId: create-resource-association] */
    /**
     * Create resource association
     *
     * Create a resource association.
     */
    public static function post(\InfobipSDK\DTOs\N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342b\ResourceAssociationRequest $body): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\Provisioning\Resource1\Associations::class)->post($body);
    }
}
