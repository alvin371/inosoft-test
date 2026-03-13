<?php

namespace App\Enums;

enum ResultStatus: string
{
    case Pass = 'pass';
    case Fail = 'fail';
    case NA = 'na';
    case Pending = 'pending';
}
