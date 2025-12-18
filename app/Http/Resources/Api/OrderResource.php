<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // return parent::toArray($request);

        return [
            'id'            => $this->id,
            "user"          => $this->user,
            "patch_type"    => $this->patch_type,
            'delivery'      => $this->delivery,
            'coverage'      => $this->coverage,
            "quantity"      => $this->quantity,
            "backing"       => $this->backing,
            "border_type"   => $this->border_type,
            'thread_type'   => $this->thread_type,
            "design_name"   => $this->design_name,
            "company"       => $this->company,
            "details"       => $this->details,
            "status"        => $this->status,
            "invoice"       => $this->invoice,    
            "created_at"    => $this->created_at,
            "updated_at"    => $this->updated_at,
            "amount_pretty"        => addCurrency($this->invoice->amount ?? 0),
            "created_at_pretty"    => showDate($this->created_at),
            "multipart"     =>[
                'name'      =>  'emailAttacement',
                'content'   => $this->files
                
            ]
        ];
    }
}
