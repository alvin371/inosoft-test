<?php

namespace App\Enums;

enum ValueType: string
{
    case Boolean = 'boolean';
    case Text = 'text';
    case Number = 'number';
    case Select = 'select';
}
