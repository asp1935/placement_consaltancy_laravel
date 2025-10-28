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
        Schema::create('company_jobs', function (Blueprint $table) {
            $table->id();

            // Basic details
            $table->string('job_title');
            $table->string('company_name');
            $table->text('description')->nullable();
            $table->string('education_ids')->nullable();
            $table->integer('openings')->nullable();
            $table->integer('min_exp')->nullable();
            $table->integer('max_exp')->nullable();

            $table->boolean('is_active')->default(true);

            $table->unsignedBigInteger('working_mode_id')->nullable();
            $table->unsignedBigInteger('job_type_id')->nullable();
            $table->unsignedBigInteger('job_category_id')->nullable();
            $table->unsignedBigInteger('sub_job_category_id')->nullable();

            $table->string('location')->nullable();

            $table->timestamps();

            // $table->foreign('education_id')->references('id')->on('educations')->nullOnDelete();
            $table->foreign('working_mode_id')->references('id')->on('working_modes')->nullOnDelete();
            $table->foreign('job_type_id')->references('id')->on('job_types')->nullOnDelete();
            $table->foreign('job_category_id')->references('id')->on('job_categories')->nullOnDelete();
            $table->foreign('sub_job_category_id')->references('id')->on('sub_job_categories')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_jobs');
    }
};
