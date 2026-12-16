<?php

namespace App\Enums;

enum NotificationType: string
{
    case AppointmentReminder = 'appointment_reminder';
    case MedicationReminder = 'medication_reminder';
    case ArticlePublished = 'article_published';
    case AdminBroadcast = 'admin_broadcast';
}
