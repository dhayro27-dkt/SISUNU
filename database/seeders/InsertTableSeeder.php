<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Career;
use App\Models\Headquarter;
use App\Models\Modality;
use App\Models\PaymentConcept;
use App\Models\PaymentType;
use App\Models\Place;
use App\Models\Requirement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InsertTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Place::insert(config('project.places'));
    	PaymentType::insert(config('project.paymentTypes'));
    	PaymentConcept::insert(config('project.paymentConcepts'));
    	Requirement::insert(config('project.requirements'));
    	Modality::insert(config('project.modalities'));

    	// foreach (config('project.modalities') as $m) {

    	// }

    	Area::insert(config('project.areas'));

        foreach (config('project.headquarters') as $headquarter) {
        	$h = Headquarter::create($headquarter);
        	if($h->id === 1){
        		$code = [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21];
        		$i = 0;
	        	foreach (config('project.careers') as $career) {
	        		$c = Career::create($career);
	        		$quantity = $h->careers()->whereHas('area', function($q) use ($c){
			        	$q->where('area_id', $c->area_id);
			        })->count() + 1;
	        		$h->careers()->save($c, ['code' => 'C'.$code[$i], 'order' => $quantity, 'state' => 1]);
	        		$i++;
	        	}
	        }else{
	        	$career = Career::find(1);
	        	$h->careers()->save($career, ['code' => 'C22', 'order' => 1, 'state' => 1]);

	        	$career2 = Career::find(9);
	        	$h->careers()->save($career2, ['code' => 'C23', 'order' => 1, 'state' => 1]);
	        }
        }

    }
}
