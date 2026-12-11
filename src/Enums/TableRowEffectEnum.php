<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Visual effect for table row.
 *
 * Used by:
 * - 6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5.TableRowEffect
 */
enum TableRowEffectEnum: string
{
    case BASICS = 'BASICS';
    case ERROR = 'ERROR';
    case NOTE = 'NOTE';
    case NOEFFECT = 'NO_EFFECT';
    case SUCCESS = 'SUCCESS';
    case UPDATE = 'UPDATE';
}
