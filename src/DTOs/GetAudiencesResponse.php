<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GetAudiencesResponseAudiences;
use \SDKRuntime\Models\DTO;

final class GetAudiencesResponse extends DTO
{
    public GetAudiencesResponseAudiences $audiences;
}
