<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RoadsideAssistanceRequestInboundContentRequest;
use \InfobipSDK\Enums\RoadsideAssistanceInboundContentType;
use \SDKRuntime\Models\DTO;

final class RoadsideAssistanceRequestInboundContent extends DTO
{
    public RoadsideAssistanceInboundContentType $type;

    public Location2 $location;

    public RoadsideAssistanceRequestInboundContentRequest $request;
}
