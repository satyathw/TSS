<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;

class Customer extends Model
{
    protected $table = 'customer';
    protected $primaryKey = 'id_customer';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'alamat',
    ];
}


// class Customer extends Model
// {
//     protected $table = 'customer';
//     protected $primaryKey = 'id_customer';
//     public $timestamps = false;

//     // WAJIB ADA
//     protected $fillable = [
//         'nama_customer',
//         'alamat',
//         'no_telp',
//         'email',
//         'password',
//     ];

//     protected $hidden = ['password'];

//     // 1 Customer punya banyak Order
//     public function orders()
//     {
//         return $this->hasMany(Order::class, 'id_customer');
//     }
// }


// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Customer extends Model
// {
//     protected $table = 'customer';
//     protected $primaryKey = 'id_customer';
//     public $timestamps = false;

//     // 1 Customer punya banyak Order
//     public function orders()
//     {
//         return $this->hasMany(Order::class, 'id_customer');
//     }
// }
