<?php

namespace App\Models;

use Eloquent;

class StudentHelpSupport extends Eloquent
{
    protected $table = 'student_help_support_tickets';

    protected $fillable = ['user_id', 'my_class_id', 'supervisor_id', 'subject', 'message', 'priority', 'status', 'resolution', 'resolved_by'];

    public function recipients()
    {
        return $this->belongsToMany(\App\User::class, 'student_help_support_recipients', 'ticket_id', 'user_id')->withTimestamps();
    }

    public function student()
    {
        return $this->belongsTo(\App\User::class, 'user_id');
    }

    public function selectedTeacher()
    {
        return $this->belongsTo(\App\User::class, 'supervisor_id');
    }

    public function myClass()
    {
        return $this->belongsTo(MyClass::class, 'my_class_id');
    }
}
