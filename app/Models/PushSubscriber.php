<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use NotificationChannels\WebPush\HasPushSubscriptions;

class PushSubscriber extends Model
{
    use Notifiable, HasPushSubscriptions;

    protected $guarded = [];
}