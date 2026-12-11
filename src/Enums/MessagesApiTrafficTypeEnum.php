<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Traffic type classification for message sending. Supported by Viber for non-template messages only.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiTrafficType
 * - 9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488.Label
 * - c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.TrafficType
 */
enum MessagesApiTrafficTypeEnum: string
{
    case PROMOTIONAL = 'PROMOTIONAL';
    case TRANSACTIONAL = 'TRANSACTIONAL';
}
