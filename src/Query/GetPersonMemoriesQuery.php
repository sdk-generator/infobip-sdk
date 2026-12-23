<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection,
    N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemorySortField
};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetPersonMemoriesQuery extends QueryParams
{
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection $direction;

    public N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemorySortField $orderBy;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 50)]
    public int $size;
}
