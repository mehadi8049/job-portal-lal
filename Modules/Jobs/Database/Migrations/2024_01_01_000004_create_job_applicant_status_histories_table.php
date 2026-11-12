<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds shortlisting metadata to job_applicants and keeps an audit trail of
 * every status change so employers can review the application timeline.
 */
class CreateJobApplicantStatusHistoriesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('job_applicants', 'shortlisted_at')) {
            Schema::table('job_applicants', function (Blueprint $table) {
                $table->timestamp('shortlisted_at')->nullable()->after('status_note');
                $table->unsignedBigInteger('shortlisted_by')->nullable()->after('shortlisted_at');
            });
        }

        if (!Schema::hasTable('job_applicant_status_histories')) {
            Schema::create('job_applicant_status_histories', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('job_applicant_id');
                $table->string('status', 50);
                $table->text('note')->nullable();
                $table->unsignedBigInteger('changed_by')->nullable();
                $table->timestamps();

                $table->index('job_applicant_id');
                $table->index('status');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('job_applicant_status_histories');

        if (Schema::hasColumn('job_applicants', 'shortlisted_at')) {
            Schema::table('job_applicants', function (Blueprint $table) {
                $table->dropColumn(['shortlisted_at', 'shortlisted_by']);
            });
        }
    }
}
