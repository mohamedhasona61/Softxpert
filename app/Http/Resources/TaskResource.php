<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'due_date' => $this->due_date ? $this->due_date->toDateString() : null,
            'assignee' => $this->assignee ? [
                'id' => $this->assignee->id,
                'name' => $this->assignee->name,
                'email' => $this->assignee->email,
            ] : null,
            'creator' => $this->creator ? [
                'id' => $this->creator->id,
                'name' => $this->creator->name,
                'email' => $this->creator->email,
            ] : null,
            'dependencies' => $this->whenLoaded('dependencies', $this->dependencies->map(function ($d) {
                return [
                    'id' => $d->id,
                    'title' => $d->title,
                    'status' => $d->status,
                ];
            })),
            'dependents' => $this->whenLoaded('dependents', $this->dependents->map(function ($d) {
                return [
                    'id' => $d->id,
                    'title' => $d->title,
                    'status' => $d->status,
                ];
            })),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
