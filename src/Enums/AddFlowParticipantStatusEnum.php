<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Processing status of the participant.
 *
 * Used by:
 * - 900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0.AddFlowParticipantStatus
 */
enum AddFlowParticipantStatusEnum: string
{
    case ACCEPTED = 'ACCEPTED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
}
