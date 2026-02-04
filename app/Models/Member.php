<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_code',
        'name',
        'email',
        'phone',
        'address',
        'join_date'
    ];

    protected $casts = [
        'join_date' => 'date'
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings()
    {
        return $this->borrowings()->where('status', 'borrowed');
    }

    public function hasActiveBorrowings()
    {
        return $this->activeBorrowings()->exists();
    }

    public static function generateMemberCode()
    {
        $year = Carbon::now()->format('Y');
        $lastMember = self::whereYear('created_at', $year)
                          ->orderBy('id', 'desc')
                          ->first();
        
        if ($lastMember) {
            $lastNumber = (int) substr($lastMember->member_code, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return 'MBR' . $year . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($member) {
            if (empty($member->member_code)) {
                $member->member_code = self::generateMemberCode();
            }
        });
    }
}