<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PersonSummaryFactApiResponse;
use \TypedArray\TypedCollection;

final class PersonSummaryApiResponseFacts extends TypedCollection
{
    protected PersonSummaryFactApiResponse $type;
}
