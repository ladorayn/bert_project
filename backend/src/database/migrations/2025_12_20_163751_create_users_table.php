<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('user_id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('image')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('community_id')->nullable();
            $table->string('wa_group')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->enum('status_redeem', ['active', 'inactive'])->default('active');
            $table->datetime('last_redeem')->nullable();
            $table->date('last_redeem_date')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->datetime('reset_at')->nullable();
            $table->string('reset_by')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->enum('hijab', ['yes', 'no'])->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->date('tanggal_lahir_anak_pertama')->nullable();
            $table->date('tanggal_lahir_anak_kedua')->nullable();
            $table->date('tanggal_lahir_anak_ketiga')->nullable();
            $table->date('tanggal_lahir_anak_keempat')->nullable();
            $table->string('area_domisili')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kota')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kode_pos')->nullable();
            $table->text('alamat')->nullable();
            $table->string('personal')->nullable();
            $table->string('skintype')->nullable();
            $table->string('username_instagram')->nullable();
            $table->string('profile_instagram')->nullable();
            $table->integer('followers_instagram')->nullable();
            $table->decimal('engagement_rate_instagram', 5, 2)->nullable();
            $table->string('username_tiktok')->nullable();
            $table->string('profile_tiktok')->nullable();
            $table->integer('followers_tiktok')->nullable();
            $table->decimal('engagement_rate_tiktok', 5, 2)->nullable();
            $table->string('remember_token')->nullable();
            $table->string('token')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
