<?php

declare(strict_types=1);

namespace InfobipSDK\People\Resource2\Tags\ByName;

final class Persons extends \InfobipSDK\InfobipOpenAPISpecificationSDK
{
    /** DELETE /people/2/tags/{name}/persons [operationId: remove-tag-from-people-batch] */
    /**
     * Remove tag from people batch
     *
     * This method allows you to remove tag from multiple people.<br>**NOTE** Array size of the batch remove request is limited to `1000` people.
     */
    public static function delete(string $name, \InfobipSDK\Requests\BatchBodyRequest|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): string
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource2\Tags\ByName\Persons::class)->delete($name, $body);
    }

    /** PATCH /people/2/tags/{name}/persons [operationId: add-tag-to-people-batch] */
    /**
     * Add tag to people batch
     *
     * This method allows you to assign tag to multiple people.<br>**NOTE** Array size of the batch add request is limited to `1000` people.
     */
    public static function patch(string $name, \InfobipSDK\Requests\AllOfAddTagToPeopleBatchBody\BatchBodyRequest|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): void
    {
        self::client()->resource(\InfobipSDK\Resources\People\Resource2\Tags\ByName\Persons::class)->patch($name, $body);
    }
}
