<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sites', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('address')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_no')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('emergency_name')->nullable();
            $table->string('emergency_phone')->nullable();
            $table->string('department')->nullable();
            $table->string('job_title')->nullable();
            $table->foreignId('home_site_id')->nullable()->constrained('sites');
            $table->boolean('uses_company_transport')->default(false);
            $table->string('transport_mode')->default('NONE');
            $table->text('pickup_address')->nullable();
            $table->string('status')->default('ACTIVE');
            $table->timestamps();
            $table->index('home_site_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('employees')->nullOnDelete();
        });

        Schema::create('employee_site_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('shift_types', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('crosses_midnight')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('site_shift_types', function (Blueprint $table) {
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shift_type_id')->constrained()->cascadeOnDelete();
            $table->primary(['site_id', 'shift_type_id']);
        });

        Schema::create('rotation_patterns', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('cycle_length_days');
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('rotation_pattern_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pattern_id')->constrained('rotation_patterns')->cascadeOnDelete();
            $table->unsignedSmallInteger('day_index');
            $table->foreignId('shift_type_id')->nullable()->constrained('shift_types')->nullOnDelete();
            $table->boolean('is_off')->default(false);
            $table->unique(['pattern_id', 'day_index']);
        });

        Schema::create('crews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->foreignId('pattern_id')->constrained('rotation_patterns');
            $table->date('anchor_date');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->index('site_id');
        });

        Schema::create('employee_crew_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('crew_id')->constrained()->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamps();
            $table->index(['employee_id', 'start_date', 'end_date']);
        });

        Schema::create('roster_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->date('work_date');
            $table->foreignId('shift_type_id')->nullable()->constrained('shift_types')->nullOnDelete();
            $table->boolean('is_off')->default(false);
            $table->string('reason')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unique(['employee_id', 'work_date']);
            $table->timestamps();
            $table->index('work_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roster_overrides');
        Schema::dropIfExists('employee_crew_assignments');
        Schema::dropIfExists('crews');
        Schema::dropIfExists('rotation_pattern_days');
        Schema::dropIfExists('rotation_patterns');
        Schema::dropIfExists('site_shift_types');
        Schema::dropIfExists('shift_types');
        Schema::dropIfExists('employee_site_assignments');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
        });
        Schema::dropIfExists('employees');
        Schema::dropIfExists('sites');
    }
};