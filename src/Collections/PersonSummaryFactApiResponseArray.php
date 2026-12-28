<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PersonSummaryFactApiResponse;
use \TypedArray\TypedCollection;

final class PersonSummaryFactApiResponseArray extends TypedCollection
{
    protected PersonSummaryFactApiResponse $type;
}
