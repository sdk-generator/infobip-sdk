<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ListItemResourceFields;
use \SDKRuntime\Attributes\{Items, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"fields":{"uniqueItems":true}}}')]
final class ListItemResource extends DTO
{
    #[Required, Items(min: 1, max: 128)]
    public ListItemResourceFields $fields;

    #[Wire('type')]
    public const string TYPE = 'Object';
}
