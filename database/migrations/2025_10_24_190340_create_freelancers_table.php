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
        Schema::create('freelancers', function (Blueprint $table) {
          $table->ulid('id')->primary();
            $table->string('fullname');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('country')->nullable();
            $table->text('bio')->nullable();
            $table->float('rating')->default(0);
            $table->enum('experience',['0-1','1-3','3-5','5+']);
            $table->unsignedBigInteger('completed_projects')->default(0);
            $table->date('registration_date')->nullable();
            $table->string('id_img')->nullable();
            $table->string('self_img')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('verification_token', 100)->nullable()->unique();
            $table->boolean('is_verification_card')->default(false);
            $table->timestamp('verification_token_send_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('freelancers');
    }
};
