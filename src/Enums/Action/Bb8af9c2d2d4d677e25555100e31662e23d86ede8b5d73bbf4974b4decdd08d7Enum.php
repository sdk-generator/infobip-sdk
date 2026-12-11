<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Action;

/**
 * An optional action performed for an API request authenticated by this specific API key. The `FILL` option is used when an API endpoint inserts linked Application and Entity IDs into a request, if missing. The `FORCE` option is used when an API endpoint overrides linked Application and Entity IDs with the ones from this platform. If the action is left blank, the API endpoint will only perform an authorization check without injecting values into the request.
 *
 * Used by:
 * - bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7.Action
 */
enum Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7Enum: string
{
    case FILL = 'FILL';
    case FORCE = 'FORCE';
}
