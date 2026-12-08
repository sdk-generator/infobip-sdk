<?php

declare(strict_types=1);

namespace InfobipSDK\People\Resource2\Persons\ByPersonId\Lists\ByListName;

final class Items extends \InfobipSDK\InfobipOpenAPISpecificationSDK
{
    /** DELETE /people/2/persons/{personId}/lists/{listName}/items [operationId: deprecated-delete-list-items] */
    /**
     * Delete items
     *
     * Deletes items with given identifiers and returns rest items of the updated list.
     *
     * @deprecated
     */
    public static function delete(\InfobipSDK\PathParams\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items $identifier, ?\InfobipSDK\Params\Query\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items\Delete $query = null): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items::class)->delete($identifier, $query);
    }

    /** GET /people/2/persons/{personId}/lists/{listName}/items [operationId: deprecated-get-list-items] */
    /**
     * Get items
     *
     * Returns a single item or set of items of a list.
     *
     * @deprecated
     */
    public static function get(\InfobipSDK\PathParams\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items $identifier, ?\InfobipSDK\Params\Query\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items\Get $query = null): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items::class)->get($identifier, $query);
    }

    /** POST /people/2/persons/{personId}/lists/{listName}/items [operationId: deprecated-append-list-items] */
    /**
     * Append items
     *
     * Adds new items to a list and returns all items of the updated list.
     *
     * @deprecated
     */
    public static function post(\InfobipSDK\PathParams\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items $identifier, \InfobipSDK\Collections\DeprecatedAppendListItemsBodyArray\ItemsBodyCollection $body): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items::class)->post($identifier, $body);
    }

    /** PATCH /people/2/persons/{personId}/lists/{listName}/items/{itemId} [operationId: deprecated-update-list-item] */
    /**
     * Update an item
     *
     * Updates only fields of the item that are presented in a given data.<br>Missing fields will be preserved.<br>Returns all items of the updated list.
     *
     * @deprecated
     */
    public static function patchByItemId(\InfobipSDK\PathParams\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items\ByItemId $identifier, \InfobipSDK\DTOs\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items\ByItemId\Patch $body): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items::class)->patchByItemId($identifier, $body);
    }

    /** PUT /people/2/persons/{personId}/lists/{listName}/items/{itemId} [operationId: deprecated-replace-list-item] */
    /**
     * Replace an item
     *
     * Replaces an item of a list and returns all items of the updated list.
     *
     * @deprecated
     */
    public static function putByItemId(\InfobipSDK\PathParams\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items\ByItemId $identifier, \InfobipSDK\DTOs\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items\ByItemId\Put $body): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items::class)->putByItemId($identifier, $body);
    }
}
