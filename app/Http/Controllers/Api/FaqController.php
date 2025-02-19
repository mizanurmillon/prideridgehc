<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;


class FaqController extends Controller
{
    use ApiResponse;

    public function FaqAll()
    {
        $faq = Faq::where('status', 'active')->get();

        if ($faq->isEmpty()) {
            return $this->error([], 'Faq not found', 200);
        }

        return $this->success($faq, 'Faq fetch Successful!', 200);
    }
}
