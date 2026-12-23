<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LeaderboardEntry;
use \TypedArray\TypedCollection;

final class LeaderboardResponseScores extends TypedCollection
{
    protected LeaderboardEntry $type;
}
