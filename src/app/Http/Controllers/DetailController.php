<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class DetailController extends Controller
{
    public function index($detail) {
        
        $collection = collect();
        $sub = collect();
        
        //フッターコンテンツアテネ
        $sub->put("title", "Athens");
        $sub->put("url", "athens");
        $sub->put("img", "P1018182.jpg");
        $sub->put("coments", "アテネ");
        $collection->put("athens", $sub);
        
        //フッターコンテンツメテオラ
        $sub = collect();
        $sub->put("title", "Meteora");
        $sub->put("url", "meteora");
        $sub->put("img", "P1018352.jpg");
        $sub->put("coments", "メテオラ");
        $collection->put("meteora", $sub);
        
        //フッターコンテンツサントリーニ
        $sub = collect();
        $sub->put("title", "Santorini");
        $sub->put("url", "santorini");
        $sub->put("img", "P1019442.jpg");
        $sub->put("coments", "サントリーニ");
        $collection->put("santorini", $sub);
        
        //フッターコンテンツロドス
        $sub = collect();
        $sub->put("title", "Rodos");
        $sub->put("url", "rodos");
        $sub->put("img", "P1019131.jpg");
        $sub->put("coments", "ロドス");
        $collection->put("rodos", $sub);
        
        $collection->pull($detail);
        
        return view("detail")->with("contents", $detail)->with("collection", $collection);
    }
}
