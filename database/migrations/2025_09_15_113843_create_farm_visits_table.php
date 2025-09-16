<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFarmVisitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('farm_visits', function (Blueprint $table) {
            $table->id();
            $table->string('visitorName');
            $table->string('email');
            $table->string('phone');
            $table->date('visitDate');
            $table->string('visitTime');
            $table->string('groupSize');
            $table->string('visitType');
            $table->text('specialRequests')->nullable();
            $table->timestamps();
        });
    }    
}
