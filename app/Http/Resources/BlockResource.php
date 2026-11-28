<?php

namespace App\Http\Resources;

use App\Http\Resources\Concerns\TransformsArticleContent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlockResource extends JsonResource
{
    use TransformsArticleContent;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->transformContent(is_array($this->content) ? $this->content : []),
        ];
    }
}
