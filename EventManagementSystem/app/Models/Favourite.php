<?php
// app/Models/Favourite.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Favourite extends Model
{
    protected $fillable = ['user_id', 'media_id'];
}