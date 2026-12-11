<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Conversation status.
 *
 * Used by:
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.ClosedConversationEventPayload.Status
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.ConversationEventPayload.Status
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.FormFieldUpdatedEventPayload.Status
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.MessageEventPayload.Status
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.NoteEventPayload.Status
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.SlaPolicyUpdatedEventPayload.Status
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.TagAddedEventPayload.Status
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.TagRemovedEventPayload.Status
 * - e89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2.ConversationStatus
 */
enum ConversationStatusEnum: string
{
    case CLOSED = 'CLOSED';
    case OPEN = 'OPEN';
    case PENDING = 'PENDING';
    case SOLVED = 'SOLVED';
    case WAITING = 'WAITING';
}
