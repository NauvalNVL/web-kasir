<?php

namespace App\Features\Sales\Controllers;

use App\Features\Sales\Concerns\HasTerminal;
use App\Http\Controllers\Controller;

abstract class BaseSalesController extends Controller
{
    use HasTerminal;
}
