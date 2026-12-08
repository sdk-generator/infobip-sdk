<?php

declare(strict_types=1);

namespace InfobipSDK\People\Resource3;

final class Lists extends \InfobipSDK\InfobipOpenAPISpecificationSDK
{
    /** DELETE /people/3/lists [operationId: delete-lists] */
    /**
     * Delete lists
     *
     * Deletes a single or multiple list attributes of a profile.
     */
    public static function delete(?\InfobipSDK\Params\Query\People\Resource3\Lists\Delete $query = null): void
    {
        self::client()->resource(\InfobipSDK\Resources\People\Resource3\Lists::class)->delete($query);
    }

    /** GET /people/3/lists [operationId: get-lists] */
    /**
     * Get lists
     *
     * Returns all items of a single or multiple list attributes.
     */
    public static function get(?\InfobipSDK\Params\Query\People\Resource3\Lists\Get $query = null): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource3\Lists::class)->get($query);
    }

    /** PATCH /people/3/lists/{listName} [operationId: update-list] */
    /**
     * Update a list
     *
     * Updates the fields of list items passed in the request.
     * Missing items and fields will keep their values.
     * Returns all items of the updated list.
     */
    public static function patchByListName(string $listName, \InfobipSDK\Collections\UpdateListBodyArray\ListBodyCollection $body, ?\InfobipSDK\Params\Query\People\Resource3\Lists\ByListName\Patch $query = null): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource3\Lists::class)->patchByListName($listName, $body, $query);
    }

    /** PUT /people/3/lists/{listName} [operationId: replace-list] */
    /**
     * Replace a list
     *
     * Replaces all items in a list attribute and returns all items of the updated list.
     */
    public static function putByListName(string $listName, \InfobipSDK\Collections\ReplaceListBodyArray\ListBodyCollection $body, ?\InfobipSDK\Params\Query\People\Resource3\Lists\ByListName\Put $query = null): mixed
    {
        return self::client()->resource(\InfobipSDK\Resources\People\Resource3\Lists::class)->putByListName($listName, $body, $query);
    }
}
