<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('zakat_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zakat_type_id');
            $table->string('person_title', 10);
            $table->string('name', 100)->index();
            $table->string('email', 100)->nullable();
            $table->string('phone', 15);
            $table->double('amount');
            $table->foreignId('bank_id')->nullable();
            $table->string('proof')->nullable();
            $table->string('status', 10)->nullable(); // paid, canceled, pending
            $table->timestamps();

            $table->foreign('zakat_type_id')->references('id')->on('zakat_types');
            $table->foreign('bank_id')->references('id')->on('bank_lists');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zakat_payments');
    }
};
