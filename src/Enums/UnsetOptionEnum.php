<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used for unsetting configuration options. <br /> <b>If a property appears both in unset, and in the body of the request, it will <u>FIRST</u> be removed, and then <u>UPDATED</u> with the value from the request body!</b>
 *
 * Used by:
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.UnsetOption
 */
enum UnsetOptionEnum: string
{
    case ANSWERS = 'ANSWERS';
    case AUTORESPONSE = 'AUTORESPONSE';
    case BLOCKLISTCONFIGURATION = 'BLOCKLISTCONFIGURATION';
    case CONVERSATIONS = 'CONVERSATIONS';
    case FORWARDING = 'FORWARDING';
    case PLATFORM = 'PLATFORM';
    case USERNAME = 'USERNAME';
}
