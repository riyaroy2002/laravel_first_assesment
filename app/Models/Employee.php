<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
        use HasFactory;

        protected $fillable = [
            'name',
            'email',
            'phone',
            'designation',
            'salary',
            'photo'
        ];

        protected $casts = [
          'salary' => 'decimal:2'
        ];

        protected $appends = ['photo_url'];
        public function getPhotoUrlAttribute()
        {
            return ("{$this->photo}") ? url()->to('/' . "{$this->photo}") : '';
        }
}