<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\PersonUniqueFieldType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class DeleteListItemsQuery extends QueryParams
{
    #[Required, Length(min: 1)]
    public string $identifier;

    #[Required]
    public Strings $itemIds;

    public string $sender;

    #[Required]
    public PersonUniqueFieldType $type;
}
