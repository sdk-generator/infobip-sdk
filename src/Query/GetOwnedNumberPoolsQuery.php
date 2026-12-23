<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNumberPoolAvailability;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetOwnedNumberPoolsQuery extends QueryParams
{
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNumberPoolAvailability $availability;

    #[Format('int32')]
    public int $page;

    public string $registrarRecordId;

    #[Format('int32')]
    public int $size;
}
