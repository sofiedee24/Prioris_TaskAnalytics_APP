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
        /*
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
        */

        Schema::create('tasks', function (Blueprint $table) {
            $table->id(); // primary key
        
            $table->string('taskName');          // title of the task
            $table->text('description')->nullable(); // detailed description
            $table->enum('status', ['pending', 'in_progress', 'done'])->default('pending'); // task status
            $table->unsignedInteger('priority')->default(1); // priority level (1 = low, 2 = medium, 3 = high)
            $table->date('due_date')->nullable(); // optional due date
        
            //$table->unsignedBigInteger('user_id'); // foreign key reference to users table
            //$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        
            $table->timestamps(); // created_at & updated_at
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
