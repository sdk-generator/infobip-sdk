<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The status of a specified RCS template. Possible values:
 * * `PENDING`: Status indicating that the template has still not been approved by any provider and that there is at least one more provider reviewing the template.
 * * `APPROVED`: Status indicating that the template has been approved by all required providers.
 * * `REJECTED`: Status indicating that the template has been rejected by all required providers.
 * * `SUSPENDED`: Status indicating that the template has been suspended by all required providers.
 * * `APPROVED_IN_PROGRESS`: Status indicating that the template has been approved by at least one provider and that there is at least one more provider reviewing the template.
 * * `APPROVED_PARTIALLY`: Status indicating that the template has been approved by at least one provider and that there is no more providers reviewing the template.
 *
 * Please note that the template must be approved by the provider before it can be used for messaging. For detailed status per provider please check [Get RCS template status](#channels/rcs/rcs-service-management/rcs-template-management/rcs-template-get-status) endpoint.
 *
 * Used by:
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.RcsTemplateApiStatus
 */
enum RcsTemplateApiStatusEnum: string
{
    case APPROVED = 'APPROVED';
    case APPROVEDINPROGRESS = 'APPROVED_IN_PROGRESS';
    case APPROVEDPARTIALLY = 'APPROVED_PARTIALLY';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
    case SUSPENDED = 'SUSPENDED';
}
