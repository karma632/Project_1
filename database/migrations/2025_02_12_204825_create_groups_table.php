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
        Schema::create('groups', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('group_name'); // Group name
            $table->unsignedBigInteger('created_by')->nullable();
            $table->integer('duration_in_days')->default(30); // Default is 30 days
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade'); // Foreign key that makes the user creating the group then gives it the admin id with cascade delete
            $table->timestamps(); // Created at and updated at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};
