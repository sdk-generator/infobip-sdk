<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\EventFieldResource;

use \InfobipSDK\Collections\ListItemResourceFields;
use \SDKRuntime\Attributes\{Items, Required, Schema as Schema2, Wire};
use \SDKRuntime\Models\DTO;

#[Schema2('{"properties":{"fields":{"uniqueItems":true}}}')]
final class Schema extends DTO
{
    #[Required, Items(min: 1, max: 128)]
    public ListItemResourceFields $fields;

    #[Wire('type')]
    public const string TYPE = 'Object';
}
