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
        Schema::create('group_members', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->foreignId('group_id')->constrained('groups')->onDelete('cascade'); // Cascade delete if the group is deleted
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Cascade delete if the user is deleted
            $table->string('role')->default('member'); // Role within the group (e.g., 'member', 'admin')
            $table->integer('withdrawal_position')->nullable();
            $table->boolean('has_contributed')->default(false);
            $table->boolean('has_withdrawn')->default(false);
            $table->date('withdrawn_at')->nullable();
            $table->timestamps(); // Created at and updated at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_members');
    }
};
