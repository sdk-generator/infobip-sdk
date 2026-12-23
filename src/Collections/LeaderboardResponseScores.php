<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\LeaderboardEntry;
use \TypedArray\TypedCollection;

final class LeaderboardResponseScores extends TypedCollection
{
    protected LeaderboardEntry $type;
}
