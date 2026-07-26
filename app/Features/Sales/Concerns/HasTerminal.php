<?php

namespace App\Features\Sales\Concerns;

use App\Features\Terminal\Models\Terminal;

trait HasTerminal
{
    protected function getTerminal(): Terminal
    {
        $terminalId = session('terminal_id');
        return Terminal::findOrFail($terminalId);
    }
}
