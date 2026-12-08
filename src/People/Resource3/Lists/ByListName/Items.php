<?php

declare(strict_types=1);

namespace InfobipSDK\People\Resource3\Lists\ByListName;

final class Items extends \InfobipSDK\InfobipOpenAPISpecificationSDK
{
    /** DELETE /people/3/lists/{listName}/items [operationId: delete-list-items] */
    /**
     * Delete items
     *
     * Deletes items in a list attribute and returns all items of the updated list.
     */
    public static function delete(string $listName, ?\InfobipSDK\Params\Query\People\Resource3\Lists\ByListName\Items\Delete $query = null): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource3\Lists\ByListName\Items::class)->delete($listName, $query);
    }

    /** GET /people/3/lists/{listName}/items [operationId: get-list-items] */
    /**
     * Get items
     *
     * Get a single item or a list of items of a list attribute.
     */
    public static function get(string $listName, ?\InfobipSDK\Params\Query\People\Resource3\Lists\ByListName\Items\Get $query = null): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource3\Lists\ByListName\Items::class)->get($listName, $query);
    }

    /** POST /people/3/lists/{listName}/items [operationId: append-list-items] */
    /**
     * Append items
     *
     * Adds new items to a list attribute and returns all items of the updated list.
     */
    public static function post(string $listName, \InfobipSDK\Collections\AppendListItemsBodyArray\ItemsBodyCollection $body, ?\InfobipSDK\Params\Query\People\Resource3\Lists\ByListName\Items\Post $query = null): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource3\Lists\ByListName\Items::class)->post($listName, $body, $query);
    }

    /** PATCH /people/3/lists/{listName}/items/{itemId} [operationId: update-list-item] */
    /**
     * Update an item
     *
     * Updates the fields of a list item that are passed in the request.
     * Missing fields will keep their values.
     * Returns all items of the updated list attribute.
     */
    public static function patchByItemId(\InfobipSDK\PathParams\People\Resource3\Lists\ByListName\Items\ByItemId $identifier, \InfobipSDK\DTOs\People\Resource3\Lists\ByListName\Items\ByItemId\Patch $body, ?\InfobipSDK\Params\Query\People\Resource3\Lists\ByListName\Items\ByItemId\Patch $query = null): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource3\Lists\ByListName\Items::class)->patchByItemId($identifier, $body, $query);
    }

    /** PUT /people/3/lists/{listName}/items/{itemId} [operationId: replace-list-item] */
    /**
     * Replace an item
     *
     * Replaces an item of a list attribute and returns all items of the updated list.
     */
    public static function putByItemId(\InfobipSDK\PathParams\People\Resource3\Lists\ByListName\Items\ByItemId $identifier, \InfobipSDK\DTOs\People\Resource3\Lists\ByListName\Items\ByItemId\Put $body, ?\InfobipSDK\Params\Query\People\Resource3\Lists\ByListName\Items\ByItemId\Put $query = null): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource3\Lists\ByListName\Items::class)->putByItemId($identifier, $body, $query);
    }
}
