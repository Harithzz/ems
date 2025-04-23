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
        Schema::create('create_events', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            // ->onDelete('cascade');
            //If a record in the parent table (in your case, organizers) is deleted,
            //automatically delete all related records in the child table (create_events).

            $table->foreignId('organizer_id')->constrained('organizers')->onDelete('cascade');
            $table->string('location');
            $table->string('description');
            $table->datetime('start_datetime');
            $table->datetime('end_datetime');
            $table->json('activities');
            $table->string('image')->nullable();
            $table->string('start_register');
            $table->string('end_register');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('create_events');
    }
};
