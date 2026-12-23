<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\GetAudienceResponse;
use \TypedArray\TypedCollection;

final class GetAudiencesResponseAudiences extends TypedCollection
{
    protected GetAudienceResponse $type;
}
