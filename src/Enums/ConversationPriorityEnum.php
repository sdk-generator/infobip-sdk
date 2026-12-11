<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Conversation priority.
 *
 * Used by:
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.ClosedConversationEventPayload.Priority
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.ConversationEventPayload.Priority
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.FormFieldUpdatedEventPayload.Priority
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.MessageEventPayload.Priority
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.NoteEventPayload.Priority
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.SlaPolicyUpdatedEventPayload.Priority
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.TagAddedEventPayload.Priority
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.TagRemovedEventPayload.Priority
 * - e89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2.ConversationPriority
 * - Ccaas.Resource1.Conversations.Get.Query.Priority
 */
enum ConversationPriorityEnum: string
{
    case HIGH = 'HIGH';
    case LOW = 'LOW';
    case NORMAL = 'NORMAL';
    case URGENT = 'URGENT';
}
