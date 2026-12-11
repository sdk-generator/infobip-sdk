<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Alignment of the card.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageCardOptionsAlignmentEnum
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.Alignment
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.Alignment
 */
enum MessagesApiMessageCardOptionsAlignmentEnum: string
{
    case LEFT = 'LEFT';
    case RIGHT = 'RIGHT';
}
