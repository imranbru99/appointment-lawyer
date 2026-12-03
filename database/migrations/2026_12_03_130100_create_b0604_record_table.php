<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0604_record', function (Blueprint $table) {
            $table->id();
            $table->string('visit_title');
            $table->dateTime('booked_for')->nullable();
            $table->decimal('visit_fee', 12, 2)->default(0);
            $table->date('opened_on')->nullable();
            $table->boolean('billable')->default(false);
            $table->string('priority_band');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0604_record');
    }
};
