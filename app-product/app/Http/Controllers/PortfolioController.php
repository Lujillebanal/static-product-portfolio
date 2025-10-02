<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'xiaomi-15t-pro',

            'title' => 'Masterpieces  far closer',

            'email' => 'lujillebanal08@gmail.com',

            'phone' => '+63 912 681 0872',

            'location' => 'PH, Manila',

            'bio' => 'Leica Summilux optical lens',

            'profile_image' => 'https://r3.whistleout.com.au/public/images/articles/2025/10/xiaomi_15t_pro.jpg',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            'projects' => [], // Project data

            'experience' => [], // Experience data

            'education' => [], // Education data

            'social_links' => [], // Social media links

        ];

        return view('portfolio.index', compact('portfolio'));

    }

}