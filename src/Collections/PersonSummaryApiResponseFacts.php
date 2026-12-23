<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PersonSummaryFactApiResponse;
use \TypedArray\TypedCollection;

final class PersonSummaryApiResponseFacts extends TypedCollection
{
    protected PersonSummaryFactApiResponse $type;
}
