<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\{GetResourceRequestsQueryStatus, GetResourceRequestsQueryType, Strings};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetResourceRequestsQuery extends QueryParams
{
    public Strings $applicationId;

    public Strings $countryCode;

    public Strings $entityId;

    public Strings $id;

    #[Format('int32')]
    public int $page;

    public string $senderNameLike;

    #[Format('int32')]
    public int $size;

    public Strings $sort;

    public GetResourceRequestsQueryStatus $status;

    public GetResourceRequestsQueryType $type;
}
