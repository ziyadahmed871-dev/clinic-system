<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Message Model
 *
 * Represents a message in the doctor-patient communication system.
 * Uses polymorphic relationships to support both Doctor and Patient senders.
 *
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 */
class Message extends Model
{
  use HasFactory;

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  public $fillable = [
    'appointment_id',
    'sender_id',
    'sender_type', // 'doctor' or 'patient' (set via polymorphic relation)
    'message',
    'is_read',
    'read_at',
  ];

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  protected function casts(): array
  {
    return [
      'is_read' => 'boolean',
      'read_at' => 'datetime',
    ];
  }

  /**
   * Relationship: Message belongs to an Appointment
   * Every message is associated with an appointment
   */
  public function appointment(): BelongsTo
  {
    return $this->belongsTo(Appointment::class, 'appointment_id');
  }

  /**
   * Polymorphic Relationship: Get the sender (Doctor or Patient)
   * The sender can be either a Doctor or Patient
   *
   * Example:
   * $message->sender will return either a Doctor or Patient instance
   * $message->sender_type will be 'doctor' or 'patient'
   */
  public function sender(): MorphTo
  {
    return $this->morphTo();
  }

  /**
   * Scope: Get all messages for an appointment
   * Ordered by creation date (oldest first)
   */
  public function scopeForAppointment($query, $appointmentId)
  {
    return $query->where('appointment_id', $appointmentId)
      ->orderBy('created_at', 'asc');
  }

  /**
   * Scope: Get unread messages
   */
  public function scopeUnread($query)
  {
    return $query->where('is_read', false);
  }
}
