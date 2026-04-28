<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ServeWithBanner extends Command
{
    protected $signature = 'app:serve-with-banner';
    protected $description = 'Start the Laravel server with BRIDGE HRIS gradient banner';

    public function handle()
    {
        $this->line('');

        // Tailwind gradient colors
        // from-[#349083] → to-[#e3ea4e]
        $colors = [
            '38;2;52;144;131',
            '38;2;80;160;120',
            '38;2;110;180;110',
            '38;2;150;200;100',
            '38;2;190;220;90',
            '38;2;227;234;78',
        ];

        $banner = [
            // BRIDGE
            '██████╗ ██████╗ ██╗██████╗  ██████╗ ███████╗',
            '██╔══██╗██╔══██╗██║██╔══██╗██╔════╝ ██╔════╝',
            '██████╔╝██████╔╝██║██║  ██║██║  ███╗█████╗',
            '██╔══██╗██╔══██╗██║██║  ██║██║   ██║██╔══╝',
            '██████╔╝██║  ██║██║██████╔╝╚██████╔╝███████╗',
            '╚═════╝ ╚═╝  ╚═╝╚═╝╚═════╝  ╚═════╝ ╚══════╝',

            // HRIS
            '██╗  ██╗██████╗ ██╗███████╗',
            '██║  ██║██╔══██╗██║██╔════╝',
            '███████║██████╔╝██║███████╗',
            '██╔══██║██╔══██╗██║╚════██║',
            '██║  ██║██║  ██║██║███████║',
            '╚═╝  ╚═╝╚═╝  ╚═╝╚═╝╚══════╝',
        ];

        foreach ($banner as $i => $line) {
            // cycle colors so HRIS matches BRIDGE
            $color = $colors[$i % count($colors)];
            $this->line("\e[{$color}m  {$line}\e[0m");
        }

        $this->line('');
        $this->line("\e[38;2;140;200;105m                BRIDGE HRIS\e[0m");
        $this->line("\e[38;2;120;120;120m────────────────────────────────────────────────\e[0m");

        $this->line('  Environment : ' . app()->environment());
        $this->line('  Framework   : Laravel ' . app()->version());
        $this->line('  PHP         : ' . PHP_VERSION);
        $this->line('  Server      : http://127.0.0.1:8000');
        $this->line('  Status      : Starting server...');
        $this->line("\e[38;2;120;120;120m────────────────────────────────────────────────\e[0m");
        $this->line('');

        $this->call('serve');
    }
}
