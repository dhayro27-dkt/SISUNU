<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Career;
use App\Models\Country;
use App\Models\Disability;
use App\Models\DocumentType;
use App\Models\ForeignLanguage;
use App\Models\Headquarter;
use App\Models\Modality;
use App\Models\Nationality;
use App\Models\NativeLanguage;
use App\Models\PaymentConcept;
use App\Models\PaymentType;
use App\Models\Place;
use App\Models\Requirement;
use App\Models\Ubigeo;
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
        Country::insert(config('json.countries'));
        DocumentType::insert(config('json.document_types'));
        Place::insert(config('json.places'));
        Nationality::insert(config('json.nationalities'));
        Disability::insert(config('json.disabilities'));
        ForeignLanguage::insert(config('json.foreign_languages'));
        NativeLanguage::insert(config('json.native_languages'));
        Ubigeo::insert(config('json.ubigeos'));

    	PaymentType::insert(config('project.paymentTypes'));
    	PaymentConcept::insert(config('project.paymentConcepts'));
    	Requirement::insert(config('project.requirements'));
    	Modality::insert(config('project.modalities'));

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
