<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bChannelType,
    N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bResourceType
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bResourceAssociationRequest extends DTO
{
    #[Required, Length(max: 255)]
    public string $applicationId;

    #[Required]
    public N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bChannelType $channel;

    #[Required, Length(max: 255)]
    public string $entityId;

    #[Required, Length(max: 255)]
    public string $resourceId;

    #[Required]
    public N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bResourceType $resourceType;
}
