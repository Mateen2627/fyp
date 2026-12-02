<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSupportTicketRecipients extends Migration
{
    public function up()
    {
        Schema::create('student_help_support_recipients', function (Blueprint $table) {
            $table->unsignedInteger('ticket_id');
            $table->unsignedInteger('user_id');
            $table->timestamps();
            $table->primary(['ticket_id', 'user_id']);
            $table->foreign('ticket_id')->references('id')->on('student_help_support_tickets')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
        Schema::table('student_help_support_tickets', function (Blueprint $table) {
            $table->text('resolution')->nullable();
            $table->unsignedInteger('resolved_by')->nullable();
        });
    }

    public function down()
    {
        Schema::table('student_help_support_tickets', function (Blueprint $table) {
            $table->dropColumn(['resolution', 'resolved_by']);
        });
        Schema::dropIfExists('student_help_support_recipients');
    }
}
