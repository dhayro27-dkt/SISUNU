<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConvocatoryModalityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $places = [];
        foreach($this->places as $p) $places[] = mb_convert_case(mb_strtoupper($p->name), MB_CASE_TITLE, "UTF-8");

        return [
            'id' => $this->id,
            'exam_date' => $this->exam_date,
            'min_year_graduation' => $this->min_year_graduation,
            'max_year_graduation' => $this->max_year_graduation,
            'start_time_inscription' => $this->start_time_inscription,
            'end_time_inscription' => $this->end_time_inscription,
            'start_date_documents' => $this->start_date_documents,
            'end_date_documents' => $this->end_date_documents,
            'start_date_constancies' => $this->start_date_constancies,
            'end_date_constancies' => $this->end_date_constancies,
            'modality' => $this->modality,
            'places' => $places,
            'order' => $this->order,
            'convocatory_id' => $this->convocatory_id,
            'modality_id' => $this->modality_id,
            'state' => $this->state,
        ];
    }
}
