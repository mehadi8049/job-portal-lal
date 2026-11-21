<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSavedJobsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('saved_jobs')) {
            Schema::create('saved_jobs', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('user_id');
                $table->unsignedInteger('job_id');
                $table->timestamps();

                $table->unique(['user_id', 'job_id']);
                $table->index('user_id');
                $table->index('job_id');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('saved_jobs');
    }
}
