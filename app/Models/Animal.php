<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model {
    protected $fillable = ['title', 'description', 'image', 'status'];

    public function getStatusLabelAttribute(): string {
        return match($this->status) {
            'rare'       => 'Редкий',
            'endangered' => 'Исчезающий',
            'protected'  => 'Охраняемый',
            default      => 'Обычный',
        };
    }

    public function getStatusColorAttribute(): string {
        return match($this->status) {
            'rare'       => '#f59e0b',
            'endangered' => '#ef4444',
            'protected'  => '#3b82f6',
            default      => '#22c55e',
        };
    }
    
    public function favoritedBy() {
   	 return $this->belongsToMany(User::class, 'favorites');
	}
}