<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('events', 'price')) {
            Schema::table('events', function (Blueprint $table) {
                $table->unsignedInteger('price')->default(25000)->after('quota');
            });
        }

        $regTable = Schema::hasTable('registrations') ? 'registrations' : 'event_registrations';
        if (Schema::hasTable($regTable)) {
            Schema::table($regTable, function (Blueprint $table) use ($regTable) {
                if (!Schema::hasColumn($regTable, 'payment_method')) {
                    $table->string('payment_method')->nullable();
                }
                if (!Schema::hasColumn($regTable, 'payment_status')) {
                    $table->string('payment_status')->default('paid');
                }
                if (!Schema::hasColumn($regTable, 'amount_paid')) {
                    $table->unsignedInteger('amount_paid')->default(0);
                }
            });
        }

        // Beri harga otomatis ke semua event yang ada
        $prices = [25000, 35000, 50000, 15000, 40000, 30000, 45000, 20000, 55000, 25000];
        $events = DB::table('events')->orderBy('id')->get();
        foreach ($events as $idx => $ev) {
            DB::table('events')->where('id', $ev->id)->update([
                'price' => $prices[$idx % count($prices)]
            ]);
        }
    }

    public function down(): void
    {
        //
    }
};