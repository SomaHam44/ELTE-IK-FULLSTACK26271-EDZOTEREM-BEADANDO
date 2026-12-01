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
        Schema::create('training_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('start_date')->nullable();
            $table->integer('duration_weeks')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('group_coaches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('training_groups')->cascadeOnDelete();
            $table->foreignId('coach_id')->constrained('users')->cascadeOnDelete();
            $table->string('role')->default('head_coach');
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->timestamps();
        });

        Schema::create('group_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('training_groups')->cascadeOnDelete();
            $table->foreignId('athlete_id')->constrained('athletes')->cascadeOnDelete();
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->timestamps();
        });

        Schema::create('schedule_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('training_groups')->cascadeOnDelete();
            $table->integer('weekday'); // 1 (Hétfő) - 7 (Vasárnap)
            $table->time('start_time');
            $table->integer('duration_minutes');
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_rules');
        Schema::dropIfExists('group_memberships');
        Schema::dropIfExists('group_coaches');
        Schema::dropIfExists('training_groups');
    }
};
