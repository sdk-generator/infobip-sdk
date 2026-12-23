<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{RoadsideAssistanceInboundContentType, RsaStatus};
use \SDKRuntime\Models\DTO;

final class RoadsideAssistanceStatusInboundContent extends DTO
{
    public RoadsideAssistanceInboundContentType $type;

    public RsaStatus $status;
}
