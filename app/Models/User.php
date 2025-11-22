<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
<<<<<<< HEAD
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;
=======
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;
>>>>>>> hai/profileUser

    // Tên cột timestamp duy nhất
    const CREATED_AT = 'created_at';
    // Báo cho Laravel biết không có cột updated_at
    const UPDATED_AT = null; 

    // Chỉ định khóa chính của bạn
    protected $primaryKey = 'user_id';

    // Các trường được phép gán hàng loạt (quan trọng cho hàm create)
    protected $fillable = [
        'username',
        'email',
        'password_hash', // Phải khớp với tên cột
        'phone',
        'role',
        'full_name',
        'address',
        'image_url',
    ];

<<<<<<< HEAD
    // Để Laravel biết dùng password_hash làm mật khẩu
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
=======
    // Ẩn cột mật khẩu khi trả về JSON
    protected $hidden = [
        'password_hash',
    ];

    /**
     * Ghi đè hàm này để Laravel biết tên cột mật khẩu
     * (Cần cho các chức năng đăng nhập sau này)
     */
    public function getAuthPasswordName()
    {
        return 'password_hash';
    }
}
>>>>>>> hai/profileUser
