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
        Schema::create('dividend_statements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dividend_statement_title_id')->constrained('dividend_statement_titles')->onDelete('cascade');
            $table->string('profit_month')->nullable();
            $table->string('dividend_amount')->nullable();
            $table->string('payment_status')->nullable();
            $table->string('report_url')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dividend_statements');
    }
};
