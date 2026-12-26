<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMobileVerificationAndOtpsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('users', 'mobile_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('mobile_verified_at')->nullable()->after('email_verified_at');
            });
        }

        if (!Schema::hasTable('mobile_otps')) {
            Schema::create('mobile_otps', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedInteger('user_id')->index();
                $table->string('mobile', 30)->index();
                $table->string('code_hash');
                $table->string('purpose', 30)->default('verify');
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->timestamp('expires_at');
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();

                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mobile_otps');

        if (Schema::hasColumn('users', 'mobile_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('mobile_verified_at');
            });
        }
    }
}
