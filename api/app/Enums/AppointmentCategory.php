<?php

namespace App\Enums;

enum AppointmentCategory: string
{
    case Therapy = 'therapy';
    case Consultation = 'consultation';
    case Exam = 'exam';
}
