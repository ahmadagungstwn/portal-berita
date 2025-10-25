<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;

class SearchNews extends Component
{
    public $search = '';

    public function render()
    {
        $articles = Article::where('title', 'like', '%' . $this->search . '%')
            ->where('status', 'approved')
            ->latest()
            ->take(1)
            ->get();

        return view('livewire.search-news', [
            'articles' => $articles
        ]);
    }
}
