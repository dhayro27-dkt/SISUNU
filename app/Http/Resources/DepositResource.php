<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepositResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $deposit_details = [];
        $state_deleted = true;
        $state_edit = false;
        $total_amount_pc = 0;

        if(count($this->deposit_details)){
            foreach($this->deposit_details as $dd){
                $deposit_details[] = [
                    'id' => $dd->id,
                    'payment_concept_id' => $dd->payment_concept_id,
                    'payment_concept_description' => $dd->payment_concept->description,
                    'amount' => $dd->amount_deposited,
                    'state' => $dd->state,
                    'deleted' => false
                ];

                $total_amount_pc += $dd->amount_deposited;

                if(!$dd->state && $state_deleted){
                    $state_deleted = false;
                }else if($dd->state && !$state_edit){
                    $state_edit = true;
                }
            }
        }else{
            $deposit_details[] = [
                'id' => $this->id,
                'payment_concept_id' => $this->payment_concept_id,
                'payment_concept_description' => $this->payment_concept->description,
                'amount' => $this->amount_deposited,
                'state' => $this->state,
                'deleted' => false
            ];

            $total_amount_pc = $this->amount_deposited;

            if(!$this->state && $state_deleted){
                $state_deleted = false;
            }else if($this->state && !$state_edit){
                $state_edit = true;
            }
        }

        if($total_amount_pc < $this->amount_deposited && !$state_edit) $state_edit = true;

        return [
            'id' => $this->id,
            'document_type_id' => $this->document_type_id,
            'document_type' => $this->document_type->abbreviation,
            'document_number' => $this->document_number,
            'payment_date' => $this->payment_date,
            'movement_number' => $this->movement_number,
            'amount_deposited' => $this->amount_deposited,
            'amount_deposited_format' => $this->amount_deposited_format,
            'state' => $this->state,
            'deleted' => $state_deleted,
            'edit' => $state_edit,
            'observation' => $this->observation,
            'payment_entity_id' => $this->account->payment_entity_id,
            'payment_entity_name' => $this->account->paymentEntity->name,
            'account_id' => $this->account_id,
            'account_value' => $this->account->value,
            'collection_detail_id' => $this->collection_detail_id,
            'user_id' => $this->user_id,
            'user_name' => $this->user->fullname,
            'deposit_details' => $deposit_details
        ];
    }
}
