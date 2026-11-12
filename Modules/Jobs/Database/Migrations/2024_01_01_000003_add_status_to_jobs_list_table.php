<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds a `status` column to jobs_list.
 * Values: 'draft' or 'published' (default: 'published' to keep all existing jobs visible).
 */
class AddStatusToJobsListTable extends Migration
{
    public function up()
    {
        Schema::table('jobs_list', function (Blueprint $table) {
            $table->string('status', 20)->default('published')->after('is_active');
        });
    }

    public function down()
    {
        Schema::table('jobs_list', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
