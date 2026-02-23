<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id'   => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'handphone' => $this->handphone,
            'address' => $this->address,
            'is_active' => $this->is_active,
            'picture_url' => $this->picture_url,
            'created_at' => $this->created_at->toDateString()
        ];
    }
}
