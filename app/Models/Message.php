<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Message extends Model
{
    protected $table = 'messages';
    protected $fillable = [
        'user_id',
        'receiver_id',
        'message',
    ];

    public function user(): BelongsTo
    {
        // 'user_id' adalah foreign key di tabel messages
        return $this->belongsTo(User::class, 'user_id');
    }

    // /**
    //  * Relasi ke User sebagai pengirim (sender)
    //  */
    // public function sender(): BelongsTo
    // {
    //     // 'user_id' adalah foreign key di tabel messages
    //     return $this->belongsTo(User::class, 'user_id');
    // }

    // /**
    //  * Relasi ke User sebagai penerima (receiver)
    //  */
    // public function receiver(): BelongsTo
    // {
    //     // 'receiver_id' adalah foreign key di tabel messages
    //     return $this->belongsTo(User::class, 'receiver_id');
    // }
}
