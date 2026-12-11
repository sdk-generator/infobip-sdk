<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of input.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageInputFormInputType
 * - 91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14.InputType
 */
enum MessagesApiMessageInputFormInputTypeEnum: string
{
    case MULTILINE = 'MULTILINE';
    case SINGLELINE = 'SINGLELINE';
}
