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
        Schema::create('group_wallets', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->foreignId('group_id')->constrained('groups')->onDelete('cascade'); // Links to the groups table
            $table->decimal('balance', 15, 2)->default(0.00); // Balance with 2 decimal places
            $table->timestamps(); // Created at and updated at timestamps
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_wallets');
    }
};
