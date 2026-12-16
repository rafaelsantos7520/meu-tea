<?php

namespace App\Enums;

enum DiaryCategory: string
{
    case Communication = 'communication';
    case Autonomy = 'autonomy';
    case Feeding = 'feeding';
    case Sleep = 'sleep';
    case Behavior = 'behavior';
}
