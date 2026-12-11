<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Reason describing why the sender status was updated. Following reasons are available:
 * * `SENDER_SUBMITTED`: Sender creation or update request has been submitted and is being processed.
 * * `SENDER_CREATED_OR_EDITED`: Sender has been successfully created or edited and is available for further actions (e.g. testing).
 * * `LAUNCH_REQUEST_SUBMITTED`: Launch request has been submitted for the sender and the launch process has started.
 * * `LAUNCH_REQUEST_RESULT`: Sender status has been updated as a result of the launch request completing with providers (successfully, partially, or unsuccessfully).
 * * `NEW_PROVIDER_AVAILABLE`: A new provider has become available for an already launched Sender. The sender status has transitioned to LAUNCHED_PARTIAL_SUCCESS to indicate that launch with the new provider is available.
 * * `UNKNOWN`: Reason for the sender status update cannot be determined.
 *
 * Used by:
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.RcsSenderStatusReason
 */
enum RcsSenderStatusReasonEnum: string
{
    case LAUNCHREQUESTRESULT = 'LAUNCH_REQUEST_RESULT';
    case LAUNCHREQUESTSUBMITTED = 'LAUNCH_REQUEST_SUBMITTED';
    case NEWPROVIDERAVAILABLE = 'NEW_PROVIDER_AVAILABLE';
    case SENDERCREATEDOREDITED = 'SENDER_CREATED_OR_EDITED';
    case SENDERSUBMITTED = 'SENDER_SUBMITTED';
    case UNKNOWN = 'UNKNOWN';
}
