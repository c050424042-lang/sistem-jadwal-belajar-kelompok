<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // === USERS ===
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nim')->nullable()->unique();
            $table->string('nidn')->nullable()->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'dosen', 'ketua', 'anggota'])->default('anggota');
            $table->boolean('is_dosen')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('fcm_token')->nullable();
            $table->string('photo')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });

        // === MATA KULIAH ===
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->integer('sks')->default(3);
            $table->integer('semester')->default(1);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // === DOSEN PENGAJAR ===
        Schema::create('course_dosen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_main')->default(false);
            $table->timestamps();
        });

        // === RUANGAN ===
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->integer('capacity')->default(30);
            $table->string('location');
            $table->enum('status', ['available', 'occupied'])->default('available');
            $table->softDeletes();
            $table->timestamps();
        });

        // === KELOMPOK BELAJAR ===
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('dosen_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('description')->nullable();
            $table->integer('max_members')->default(10);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->boolean('is_public')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });

        // === ANGGOTA KELOMPOK ===
        Schema::create('group_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->enum('role', ['admin', 'member'])->default('member');
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamp('left_at')->nullable();
            $table->timestamps();
            $table->unique(['group_id', 'user_id']);
        });

        // === JADWAL BELAJAR ===
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('topic');
            $table->text('description')->nullable();
            $table->text('dosen_comment')->nullable();
            $table->timestamp('dosen_comment_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['upcoming', 'ongoing', 'done', 'cancelled'])->default('upcoming');
            $table->boolean('is_online')->default(false);
            $table->string('meeting_link')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        // === KEHADIRAN ===
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['present', 'absent', 'excused'])->nullable();
            $table->text('note')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
            $table->unique(['schedule_id', 'user_id']);
        });

        // === NOTIFIKASI ===
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('schedule_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('body');
            $table->string('type')->default('reminder');
            $table->json('data')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('group_members');
        Schema::dropIfExists('groups');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('course_dosen');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('users');
    }
};