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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // recipient
            $table->foreignId('actor_id')->nullable()->constrained('users')->onDelete('set null'); // who triggered the notification
            $table->string('type', 50); // like, comment, follow, mention
            $table->string('object_type', 50)->nullable(); // post, comment, user
            $table->unsignedBigInteger('object_id')->nullable(); // id of the object
            $table->json('data')->nullable(); // extra payload (eg. excerpt of comment)
            $table->boolean('is_read')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
