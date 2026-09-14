<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EventSetting;

class CleanupExpiredEvents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'events:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cek masa aktif dan otomatis hapus / nonaktifkan acara pernikahan klien yang sudah kedaluwarsa';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Memulai pengecekan masa aktif klien acara pernikahan...');

        $result = EventSetting::checkAndPurgeExpiredEvents();

        $this->line("--------------------------------------------------");
        $this->info("✓ Selesai!");
        $this->line("- Acara Dihapus Permanen: {$result['purged']}");
        $this->line("- Acara Dinonaktifkan:   {$result['deactivated']}");
        $this->line("- Total Diproses:         {$result['total']}");
        $this->line("--------------------------------------------------");

        return Command::SUCCESS;
    }
}
