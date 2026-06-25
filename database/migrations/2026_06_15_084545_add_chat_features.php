<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Add parent_id for reply feature in messages
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->after('message')->constrained('chat_messages')->onDelete('cascade');
            $table->boolean('is_edited')->default(false)->after('is_read');
            $table->timestamp('edited_at')->nullable()->after('is_edited');
            $table->softDeletes(); // for soft delete
        });

        // Add last_seen and online status in users table
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_seen')->nullable()->after('last_login');
            $table->boolean('is_online')->default(false)->after('last_seen');
        });
    }

    public function down()
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['parent_id', 'is_edited', 'edited_at', 'deleted_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['last_seen', 'is_online']);
        });
    }
};