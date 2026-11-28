<?php

namespace App\Console\Commands;

use App\Models\ActivationCode;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateActivationCodeCommand extends Command
{
    protected $signature = 'code:generate {count=1}';

    protected $description = 'Generate one-time station activation codes';

    public function handle(): void
    {
        $count = (int) $this->argument('count');

        for ($i = 0; $i < $count; $i++) {
            $code = Str::upper(Str::random(8));
            ActivationCode::create(['code' => $code]);
            $this->line($code);
        }
    }
}
