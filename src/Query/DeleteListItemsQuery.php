<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2PersonUniqueFieldType;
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
    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2PersonUniqueFieldType $type;
}
