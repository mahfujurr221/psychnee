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
        Schema::create('case_stories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('appointment_id');

            $table->text('chief_complaint')->nullable();
            $table->text('history_present_illness')->nullable();
            $table->text('history_past_illness')->nullable();
            $table->text('family_history')->nullable();
            $table->text('personal_history')->nullable();
            $table->text('drug_history')->nullable();
            $table->text('premorbid_temperament')->nullable();
            $table->text('mental_state_examination')->nullable();
            $table->text('general_examination')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_stories');
    }
};
