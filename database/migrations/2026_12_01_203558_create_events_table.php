<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('groom_name');
            $table->string('groom_nickname', 50)->nullable();
            $table->string('bride_name');
            $table->string('bride_nickname', 50)->nullable();
            $table->string('groom_photo')->nullable();
            $table->string('bride_photo')->nullable();
            $table->string('main_photo')->nullable();
            $table->text('groom_parents')->nullable();
            $table->text('bride_parents')->nullable();
            $table->date('event_date');
            $table->time('akad_time')->nullable();
            $table->time('reception_time')->nullable();
            $table->string('venue')->nullable();
            $table->text('address')->nullable();
            $table->text('maps_url')->nullable();
            $table->text('description')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number', 50)->nullable();
            $table->string('bank_account_name')->nullable();
            $table->text('gift_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
