<?php

namespace App\Enums;

enum MedicalRecordType: string
{
    case Exam = 'exam';
    case Prescription = 'prescription';
}
