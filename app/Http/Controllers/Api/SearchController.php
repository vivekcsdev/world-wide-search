<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Product;
use App\Models\Page;
use App\Models\Faq;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->query('q');
        $page = (int) $request->query('page', 1);
        $perPage = (int) $request->query('per_page', 10);

        // Use Laravel Scout with database driver for searching
        $blogPosts = BlogPost::search($q)->get();
        $products = Product::search($q)->get();
        $pages = Page::search($q)->get();
        $faqs = Faq::search($q)->get();

        // Map results and add type
        $results = collect()
            ->merge($this->mapResults($blogPosts, 'blog'))
            ->merge($this->mapResults($products, 'product'))
            ->merge($this->mapResults($pages, 'page'))
            ->merge($this->mapResults($faqs, 'faq'));

        
        $sorted = $results->sortByDesc(function ($item) {
            return strtotime($item['published_at']);
        })->values();

        // Paginate manually
        $total = $sorted->count();
        $paginated = $sorted->slice(($page - 1) * $perPage, $perPage)->values();

        return response()->json([
            'query' => $q,
            'results' => $paginated,
            'meta' => [
                'total' => $total,
                'page' => $page,
                'per_page' => $perPage,
                'last_page' => ceil($total / $perPage),
            ],
        ]);
    }

    private function mapResults($items, $type)
    {
        return $items->map(function ($item) use ($type) {
            return [
                'type' => $type,
                'title' => $item->title ?? $item->name ?? $item->question,
                'snippet' => substr($item->body ?? $item->description ?? $item->answer ?? $item->content, 0, 100),
                'link' => url("/{$type}/{$item->id}"),
                'published_at' => $item->published_at ?? $item->created_at,
                
            ];
        });
    }
}
