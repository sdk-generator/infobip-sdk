<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Button action type.
 *
 * Used by:
 * - 245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958.LiveChatButtonResponsePayloadType
 * - 245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958.LiveChatOutboundButtonPayloadType
 * - 747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0.UtilityButtonParameterType
 * - 781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2.ButtonPayloadType
 * - 781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2.LiveChatActionType
 * - 8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181.InstagramDmButtonType
 */
enum LiveChatButtonResponsePayloadTypeEnum: string
{
    case POSTBACK = 'POSTBACK';
    case URL = 'URL';
}
