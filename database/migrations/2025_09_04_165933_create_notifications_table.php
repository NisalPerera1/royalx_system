<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('notif_id');
            $table->foreignId('notif_user_id')->constrained('users')->onDelete('cascade');
            $table->enum('notif_type', ['PaymentDue', 'PaymentDone']);
            $table->string('notif_title');
            $table->text('notif_message');
            $table->string('notif_link');
            $table->boolean('notif_is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
