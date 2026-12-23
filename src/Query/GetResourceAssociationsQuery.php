<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{
    N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bChannelType,
    N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bResourceType
};
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Request\QueryParams;

final class GetResourceAssociationsQuery extends QueryParams
{
    #[Length(max: 255)]
    public string $applicationId;

    public N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bChannelType $channel;

    #[Length(max: 255)]
    public string $entityId;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Length(max: 255)]
    public string $resourceId;

    public N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bResourceType $resourceType;

    #[Format('int32'), Range(min: 1, max: 1000)]
    public int $size;
}
