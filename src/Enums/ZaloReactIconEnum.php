<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Reaction icon to place on a message. Use REMOVE to remove all reactions from a message.
 *
 * Used by:
 * - 6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5.ZaloReactIcon
 */
enum ZaloReactIconEnum: string
{
    case ANGRY = 'ANGRY';
    case CRYING = 'CRYING';
    case HEART = 'HEART';
    case LAUGH = 'LAUGH';
    case NERVOUS = 'NERVOUS';
    case REMOVE = 'REMOVE';
    case SHOCKED = 'SHOCKED';
    case STRONG = 'STRONG';
}
