<?php

namespace App\Exports;

use App\Models\Post;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Invoice;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
class PostsExport implements FromView
{
    public function view(): View
    {
        return view('exports.posts', 
        ['posts' => Post::with('user')->get()]
            
        );
    }
}
