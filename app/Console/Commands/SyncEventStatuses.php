<?php

namespace App\Console\Commands;

use App\Models\Event;
use Illuminate\Console\Command;

class SyncEventStatuses extends Command
{
    protected $signature = 'events:sync-status';
    protected $description = 'Memperbarui status event otomatis menjadi ongoing atau completed berdasarkan tanggal';

    public function handle(): int
    {
        $today = now()->toDateString();

        $ongoingCount = Event::where('status', 'published')
            ->whereDate('event_date', $today)
            ->update(['status' => 'ongoing']);

        $completedCount = Event::whereIn('status', ['published', 'ongoing'])
            ->whereDate('event_date', '<', $today)
            ->update(['status' => 'completed']);

        $this->info("Sinkronisasi selesai: {$ongoingCount} event ongoing, {$completedCount} event completed.");

        return self::SUCCESS;
    }
}