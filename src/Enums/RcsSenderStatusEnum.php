<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Status of the sender. It'll be updated by Infobip platform automatically and notification about sender status update will be sent to client's webhook. Following statuses are available:
 * * `DRAFT`: Status returned when the Sender is created in Draft state via the UI.
 * * `PENDING`: Status returned while the creation or update of the Sender is being processed.
 * * `READY_FOR_TESTING`: Status indicating that the Sender has been created, is unlocked for editing, and testing is allowed on any device. If the launch process finishes unsuccessfully (i.e., all Providers have REJECTED), the Sender reverts to this status.
 * * `PENDING_LAUNCH`: Status indicating that a launch has been requested through the Account Manager, RR (future), or CUP UI (future). The Sender is locked and cannot be edited.
 * * `SENDER_UPDATE_REQUIRED`: Status indicating that after PENDING_LAUNCH, an update to the Sender is required. The Sender is unlocked for editing.
 * * `LAUNCHED_IN_PROGRESS`: Status indicating that at least one Provider has successfully COMPLETED the launch of the Sender. The Sender is locked and ready for sending traffic, but the launch process with all Providers is not yet complete.
 * * `LAUNCHED_PARTIAL_SUCCESS`: Status indicating that all Providers have completed their launch process with mixed results — some Providers have COMPLETED successfully, and others have REJECTED. The Sender remains locked and can be used for sending traffic.
 * * `LAUNCHED`: Status indicating that all selected Providers have successfully COMPLETED the launch of the Sender.
 *
 * Used by:
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.RcsSenderStatus
 */
enum RcsSenderStatusEnum: string
{
    case DRAFT = 'DRAFT';
    case LAUNCHED = 'LAUNCHED';
    case LAUNCHEDINPROGRESS = 'LAUNCHED_IN_PROGRESS';
    case LAUNCHEDPARTIALSUCCESS = 'LAUNCHED_PARTIAL_SUCCESS';
    case PENDING = 'PENDING';
    case PENDINGLAUNCH = 'PENDING_LAUNCH';
    case READYFORTESTING = 'READY_FOR_TESTING';
    case SENDERUPDATEREQUIRED = 'SENDER_UPDATE_REQUIRED';
}
