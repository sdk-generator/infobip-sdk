<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Message persistence policy. If set to PERSIST_NONE, messages exchanged between customers and
 * bot will not be persisted to the database nor visible to agents once they take over the conversation.
 *
 * Used by:
 * - 59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187.MessagePersistencePolicy
 */
enum MessagePersistencePolicyEnum: string
{
    case PERSISTALL = 'PERSIST_ALL';
    case PERSISTNONE = 'PERSIST_NONE';
}
