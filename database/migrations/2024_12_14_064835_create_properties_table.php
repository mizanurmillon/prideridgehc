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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_type_id')->constrained('property_types')->onDelete('cascade');
            $table->foreignId('sub_property_id')->constrained('sub_properties')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('price');
            $table->integer('bedroom');
            $table->integer('bathroom');
            $table->string('area');
            $table->string('latitude');
            $table->string('longitude');
            $table->string('building_year')->nullable();
            $table->string('acres');
            $table->string('cumulative_days');
            $table->string('location')->nullable();
            $table->string('thumbnail');
            $table->text('description');
            $table->enum('progress_status', ['In Progress', 'Pending', 'Complete', 'Cancel'])->default('Pending');
            $table->enum('type', ['buy', 'rent']);
            $table->string('progress')->nullable()->default(0);
            $table->timestamp('estimated_complete_date')->nullable();
            $table->timestamp('planing_date')->nullable();
            $table->timestamp('construction_start_date')->nullable();
            $table->string('total_investment')->nullable();
            $table->string('target_returris')->nullable();
            $table->string('current_performance')->nullable();
            $table->string('job_creation')->nullable();
            $table->string('partnerships')->nullable();
            $table->string('affordable_housing_units')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
