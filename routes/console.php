<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\DB;
use App\Models\Kelas;

Artisan::command('test:kelas {--dry-run} {--force}', function () {
    $dry = $this->option('dry-run');
    $force = $this->option('force');

    if (! in_array(config('app.env'), ['local', 'testing'])) {
        $this->error('Command allowed only in local or testing environment.');
        return 1;
    }

    $this->info('Starting Kelas CRUD test' . ($dry ? ' (dry-run)' : ''));

    DB::beginTransaction();
    try {
        // Create
        $kelas = Kelas::create([
            'nama_kelas' => 'TEST KELAS ' . now()->format('YmdHis'),
            'barcode' => 'TEST-' . bin2hex(random_bytes(4)),
            'deskripsi' => 'Auto test created',
            'barcode_type' => 'QR'
        ]);
        $this->info("Created kelas id={$kelas->id} barcode={$kelas->barcode}");

        // Update
        $kelas->deskripsi = 'Updated by test command';
        $kelas->save();
        $this->info('Updated kelas description');

        // Optionally delete if forced
        if ($force) {
            $kelas->delete();
            $this->info('Deleted created kelas (force)');
        }

        if ($dry || ! $force) {
            DB::rollBack();
            $this->info('Rolled back transaction (no changes persisted).');
        } else {
            DB::commit();
            $this->info('Transaction committed. Changes persisted.');
        }

        return 0;
    } catch (\Throwable $e) {
        DB::rollBack();
        $this->error('Error during test: ' . $e->getMessage());
        return 1;
    }
})->describe('Safely test Kelas CRUD (use --dry-run to avoid persisting)');
