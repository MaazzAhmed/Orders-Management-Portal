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
        Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('order_title');
        $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
        $table->integer('progress')->default(0);
        $table->enum('status', ['Done','On Hold','Active','Cancelled','Revision'])
              ->default('Active');
        $table->datetime('start_date')->nullable();
        $table->datetime('deadline')->nullable();
        $table->datetime('writer_deadline')->nullable();
        $table->enum('service_type', [
            'ESSAY WRITING','DISSERTATION WRITING','COURSEWORK WRITING',
            'ASSIGNMENT WRITING','TERM PAPERS','RESEARCH PAPERS','EDITING',
            'FORMATTING','PROOFREADING','THESIS WRITING','CUSTOM ESSAY WRITING',
            'COLLEGE ESSAYS','WRITE MY PAPER','COLLEGE PAPERS','SCHOOL PAPERS',
            'BUY ESSAY PAPER','WRITE MY ESSAY','CHEAP ESSAYS',
        ])->nullable();
        $table->enum('product_type', [
            'Argumentative Essay','Comparison Essay','Descriptive Essay',
            'Evaluation Essay','Expository Essay','Informal Essay',
            'Cause And Effect Essay','Comparison And Contrast Essay',
            'Classification Essay','Literary Essay','Research Essay',
            'Review Essay','Persuasive Essay','Sequence Essay',
            'Narrative Essay','Presentation','Dissertation Formatting',
        ])->nullable();
        $table->integer('number_of_pages')->default(1);
        $table->enum('academic_level', ['High School','Under Graduate','Master','Ph.D'])
              ->nullable();
        $table->string('subject_area')->nullable();
        $table->enum('referencing_style', [
            'APA','CBE','Chicago','Harvard','MLA',
            'Oxford','Turabian','Vancouver','OSCOLA',
        ])->nullable();
        $table->integer('number_of_references')->default(0);
        $table->enum('preferred_language_style', ['ENGLISH (U.S)','ENGLISH (U.K)'])
              ->nullable();
        $table->text('description')->nullable();
        $table->string('signed', 250)->nullable();
        $table->string('order_country', 250)->nullable();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        $table->softDeletes(); 
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
