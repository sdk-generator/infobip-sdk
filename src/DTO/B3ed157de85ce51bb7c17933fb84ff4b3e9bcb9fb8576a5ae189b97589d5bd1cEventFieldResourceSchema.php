<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cListItemResourceFields;
use \SDKRuntime\Attributes\{Items, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"fields":{"uniqueItems":true}}}')]
final class B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventFieldResourceSchema extends DTO
{
    #[Required, Items(min: 1, max: 128)]
    public B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cListItemResourceFields $fields;

    #[Wire('type')]
    public const string TYPE = 'Object';
}
