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
        // 1. Users
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role');
            $table->timestamps();
        });

        // 2. Complaints
        Schema::create('complaints', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->string('address');
            $table->string('wereda');
            $table->string('title');
            $table->string('services');
            $table->text('description');
            $table->enum('resolution_status', ['pending_review', 'under_investigation', 'resolved', 'no_action_required'])->default('pending_review');
            $table->timestamps();
        });

        // 3. Feedback
        Schema::create('feedback', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users');
            $table->foreignUuid('complaint_id')->constrained('complaints');
            $table->string('services');
            $table->string('title');
            $table->text('message');
            $table->tinyInteger('rate');
            $table->enum('feedback_type', ['satisfactionFeedback', 'unsatisfactionFeedback', 'NaturlaFeedback']);
            $table->timestamps();
        });

        // 4. News
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('created_by')->constrained('users');
            $table->string('title');
            $table->text('description');
            $table->string('image_path');
            $table->string('video_source')->nullable();
            $table->string('video_url')->nullable();
            $table->timestamps();
        });

        // 5. Events
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->dateTime('event_date');
            $table->dateTime('event_end_date');
            $table->string('image');
            $table->foreignUuid('created_by')->constrained('users');
            $table->timestamps();
        });

        // 6. Training
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->dateTime('training_date');
            $table->dateTime('training_end_date');
            $table->foreignUuid('created_by')->constrained('users');
            $table->string('image');
            $table->timestamps();
        });

        // 7. Reports
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file_path');
            $table->foreignUuid('created_by')->constrained('users');
            $table->timestamps();
        });

        // 8. Announcements
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('priority');
            $table->date('published_date');
            $table->foreignUuid('created_by')->constrained('users');
            $table->timestamps();
        });

        // 9. Complaint Updates
        Schema::create('complaint_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('complaint_id')->constrained('complaints');
            $table->foreignUuid('user_id')->constrained('users');
            $table->text('message');
            $table->string('status');
            $table->foreignUuid('admin_id')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaint_updates');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('trainings');
        Schema::dropIfExists('events');
        Schema::dropIfExists('news');
        Schema::dropIfExists('feedback');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('users');
    }
};