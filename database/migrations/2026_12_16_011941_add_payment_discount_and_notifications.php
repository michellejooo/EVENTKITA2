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

        if (Schema::hasTable('registrations')) {
            Schema::table('registrations', function (Blueprint $table) {
                if (!Schema::hasColumn('registrations', 'payment_method')) {
                    $table->string('payment_method')->nullable();
                }
                if (!Schema::hasColumn('registrations', 'payment_status')) {
                    $table->string('payment_status')->default('paid');
                }
                if (!Schema::hasColumn('registrations', 'discount_code')) {
                    $table->string('discount_code')->nullable();
                }
                if (!Schema::hasColumn('registrations', 'discount_amount')) {
                    $table->unsignedInteger('discount_amount')->default(0);
                }
                if (!Schema::hasColumn('registrations', 'amount_paid')) {
                    $table->unsignedInteger('amount_paid')->default(0);
                }
            });
        }

        if (!Schema::hasTable('app_notifications')) {
            Schema::create('app_notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('message');
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        }

        $prices = [25000, 35000, 50000, 15000, 40000, 30000, 45000, 20000, 55000, 25000];
        $events = DB::table('events')->orderBy('id')->get();
        foreach ($events as $idx => $ev) {
            DB::table('events')->where('id', $ev->id)->update([
                'price' => $prices[$idx % count($prices)],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_notifications');
    }
};