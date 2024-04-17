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
        Schema::create('college_improvements', function (Blueprint $table) {
            $table->id();
            $table->boolean('active')->default(true);

            $table->string('name')->unique();
            $table->text('description');
            $table->double('points_bonus')->nullable()->default(1);
            $table->integer('cost');
            $table->integer('transaction_limit')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('college_improvements');
    }
};
