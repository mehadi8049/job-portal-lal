<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds `status`, `status_note`, and `user_id` columns to job_applicants.
 * - user_id: links the applicant to a registered User (candidate), nullable for guest applies.
 * - status:  tracks where the application stands.
 * - status_note: optional message from the employer shown in the notification.
 */
class AddStatusToJobApplicantsTable extends Migration
{
    public function up()
    {
        Schema::table('job_applicants', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('company_id');
            $table->string('status', 50)->default('pending')->after('resume_pdf');
            $table->text('status_note')->nullable()->after('status');
        });
    }

    public function down()
    {
        Schema::table('job_applicants', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'status', 'status_note']);
        });
    }
}
