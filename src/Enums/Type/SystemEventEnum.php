<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Type;

/**
 * Indicates type of system event forwarded.
 *
 * Used by:
 * - d1778b306237beb41d9922fd3fd38c085ddcf463c618d1f8ceed148892c3020d.SystemEvent.Type
 * - d1778b306237beb41d9922fd3fd38c085ddcf463c618d1f8ceed148892c3020d.SystemEventResponse.AllOfContent.Type
 */
enum SystemEventEnum: string
{
    case UserIdentityChanged = 'user_identity_changed';
}
