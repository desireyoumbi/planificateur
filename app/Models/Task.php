<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected  $fillable = [
        'title',
        'description',
        'is_completed',
        'priority',
        'due_date',
        'category_id', 
        'user_id'
    ];

    public $casts = [
        'is_completed'=>'boolean',
        'due_date'=>'date'
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

     public function user(){
        return $this->belongsTo(user::class);
    }

    public function getPriorityColorAttribute(){
        return match($this->priority){
            'Important'=>'#e85d04', //orange fonce
            'Moyennne'=>'#f4a261', // orange clair
            'Basse'=>'#a8e600', // vert citron
            default=>'#8a9bb5'
        };
    }

    //retourner en fonction des priorites
    public function getPriorityLabelAttribute(){
        return match($this->priority){
            'Important'=>'Important', 
            'Moyennne'=>'Moyennne', 
            'Basse'=>'Basse', 
            default=>'Important'


        };
    }

    public function gerProprietyIconAttribute(){
        return match($this->priority){
            'Important'=>'fa-arrow-up',
            'Moyenne'=>'fa-minus',
            'Basse'=>'fa-arrow-down',
            default =>'fa-circle'
        };
    }

   
}
