<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Participant state.
 *
 * Used by:
 * - 2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14.ConferenceFinalState
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.ParticipantState
 */
enum ConferenceFinalStateEnum: string
{
    case JOINED = 'JOINED';
    case JOINING = 'JOINING';
    case LEFT = 'LEFT';
}
