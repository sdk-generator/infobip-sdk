<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GetAudienceResponseArray;
use \SDKRuntime\Models\DTO;

final class GetAudiencesResponse extends DTO
{
    public GetAudienceResponseArray $audiences;
}
