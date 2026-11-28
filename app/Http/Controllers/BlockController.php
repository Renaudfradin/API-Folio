<?php

namespace App\Http\Controllers;

use App\Http\Resources\BlockResource;
use App\Models\Block;
use OpenApi\Attributes as OA;

class BlockController extends Controller
{
    #[OA\Get(path: '/api/blocks', summary: 'Get active blocks', tags: ['Blocks'])]
    #[OA\Response(response: 200, description: 'Get active blocks')]
    public function index()
    {
        return BlockResource::collection(Block::query()->active()->orderBy('id')->get());
    }

    #[OA\Get(path: '/api/block/{block}', summary: 'Get a block', tags: ['Blocks'])]
    #[OA\Parameter(
        name: 'block',
        in: 'path',
        required: true,
        description: 'Slug of block to return',
        schema: new OA\Schema(type: 'string'),
    )]
    #[OA\Response(response: 200, description: 'Get a block')]
    public function show(Block $block)
    {
        return BlockResource::make($block);
    }
}
