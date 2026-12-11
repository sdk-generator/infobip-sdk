<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Action type indicating whether the reaction was added or removed.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.ReactionActionType
 * - e2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7c.ReactionAction
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.ReactionAction
 */
enum ReactionActionTypeEnum: string
{
    case ADDED = 'ADDED';
    case REMOVED = 'REMOVED';
}
