<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Homepageetc;
use Illuminate\Http\Request;

class HomePageEtcController extends Controller
{
    public function SelectVideo(){
        $result = Homepageetc::select('video_description', 'video_url')->get();
        return $result;
    }

    public function SelectTotalHome(){
        $result = HomePageEtc::select('total_course', 'total_review', 'total_student')->get();
        return $result;
    }

    public function SelectTechHome(){
        $result = HomePageEtc::select('tech_description')->get();
        return $result;
    }

    public function SelectHomeTitle(){
        $result = HomePageEtc::select('home_title', 'home_subtitle')->get();
        return $result;
    }
}
