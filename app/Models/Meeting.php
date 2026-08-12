<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'day_of_week',
        'week_pattern',
        'time',
        'contribution_amount',
        'is_active',
        'user_id'
    ];

    public $casts = [
        'is_active'=>'boolean',
        'time'=>'datetime:H:i',
        'contribution_amount'=>'decimal:0'
    ];

    public function user(){
        return $this->belongsTo(user::class);
    }

    //correspondance entre les jours

    private function getDayInglish($day){
        $map = [
            'Lundi'=> 'monday',
            'Mardi'=>'tuesday',
            'Mercredi'=>'wednesday',
            'Jeudi'=> 'thurday',
            'Vendredi'=>'friday',
            'Samedi'=>'saturday',
            'Dimanche'=>'sunday'
        ];

        //retourne la valeur de $map[$day] si elle existe et n'est pas null sinon retourne monday
        return $map[$day] ?? 'monday';
    }

    public function getNextDateAttribute(){
        $now = Carbon::now();
        $dayInEnglish = $this->getDayInglish($this->day_of_week);

        if($this->week_pattern === 'weekly') {
            $nextDate = $now->copy()->next($dayInEnglish);
            if($nextDate->isSameDay($now) && $now->hour >= $this->time->hour) {
                $nextDate->addWeek();
            }
            return $nextDate;
        }

        //reunion mensuelle

        $weekMap = [

            'premier' => 1,
            'deuxieme'=> 2,
            'troisieme'=> 3,
            'quatrieme'=> 4,
            'dernier'=> -1
        ];

        $parts = explode('_',$this->week_pattern);
        $weekPosition  = $parts[0] ?? 'weekly';
        $weekNumber = $weekMap[$weekPosition] ?? 1;

        //constructeur manuelle de la date

        $currentMonth = $now->month;
        $currentYear = $now->year;

        //creer une date au premier mois

        $date = Carbon::create($currentYear,$currentMonth,1);

        //trouver le premier jour de la semaine demandee
        while($date->format('l')!== ucfirst($dayInEnglish)){
            $date->addDay();
        }

        //ajouter les semaine necessaires
        if($weekNumber>1){
            $date->addWeeks($weekNumber -1 );
        }

        //si c'est le dernier aller au dernier jour du mois 
        if($weekNumber === -1){
            $date = Carbon::create($currentYear,$currentMonth , 1)->endOfMonth();
            while($date->format('l') !== ucfirst($dayInEnglish)){
                $date->subDay();
            }
        }

        //si la date est passee , passer au mois prochain
        if($date->lt($now)){
            if($currentMonth==12){
                $currentYear++;
                $currentMonth = 1;
            }
            else{
                $currentMonth++;
            }

            $date = Carbon::create($currentYear,$currentMonth , 1);
            while($date->format('l') !== ucfirst($dayInEnglish)){
                $date->addDay();
            }

            if($weekNumber > 1){
                $date->addWeek($weekNumber -1 );
            }

            if($weekNumber === -1){
                $date = Carbon::create($currentYear,$currentMonth , 1)->endOfMonth();
                while($date->format('l')!== ucfirst($dayInEnglish)){
                    $date->subDay();
                }
            }
            }
            return $date;
    }

    public function getDaysRemainingAttribute(){
        $nextDate = $this->next_date;
        if(!$nextDate)
            return null;
        return Carbon::now()->diffInDays($nextDate,false);
    }

    public function getIsUrgentAttribute(){
        $days = $this->days_remaining;
        return $days !== null && $days >= 0 && $days <= 3;
    }

    public function getPatternLabelAttribute(){
        if($this->week_pattern === 'weekly'){
            return 'chaque' . $this->day_of_week;
        }
        $weekMap = [
            'premier' => '1er',
            'deuxieme' => '2eme',
            'troisieme'=>'3eme',
            'quatrieme'=>'4eme',
            'dernier'=>'dernier'
        ];

         $parts = explode('_',$this->week_pattern);
        $weekPosition  = $parts[0] ?? '';
        $day = $parts[1] ?? $this->day_of_week;
        $weekLabel = $weekMap[$weekPosition] ?? $weekPosition;

        return "{$weekLabel} {$day} du mois";
        
    }

    public function getFormattedContributionAttribute(){
        return number_format($this->contribution_amount,0,',','').'FCFA';
    }
}
