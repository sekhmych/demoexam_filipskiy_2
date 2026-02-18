<?php

namespace App\Http\Resources;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Application */
class ApplicationResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'start_at' => $this->start_at,
            'payment_type' => $this->payment_type,
            'review' => $this->review,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'user_id' => $this->user_id,
            'course_id' => $this->course_id,

            'course' => new CourseResource($this->whenLoaded('course')),
        ];
    }
}
