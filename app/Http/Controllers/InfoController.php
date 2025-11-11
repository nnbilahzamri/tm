<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InfoController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\View\View
     */
    public function home()
    {
        return view('home');
    }

    /**
     * Display the extreme violations page.
     *
     * @return \Illuminate\View\View
     */
    public function extreme()
    {
        return view('extreme');
    }

    /**
     * Display the extreme corruption violations page.
     *
     * @return \Illuminate\View\View
     */
    public function corruption()
    {
        return view('extreme.corruption');
    }

    /**
     * Display the extreme criminal violations page.
     *
     * @return \Illuminate\View\View
     */
    public function criminal()
    {
        return view('extreme.criminal');
    }

    /**
     * Display the extreme non-criminal violations page.
     *
     * @return \Illuminate\View\View
     */
    public function nonCriminal()
    {
        return view('extreme.non-criminal');
    }

    /**
     * Display the high violations page.
     *
     * @return \Illuminate\View\View
     */
    public function high()
    {
        return view('high');
    }

    /**
     * Display the major violations page.
     *
     * @return \Illuminate\View\View
     */
    public function major()
    {
        return view('major');
    }

    /**
     * Display the minor high violations page.
     *
     * @return \Illuminate\View\View
     */
    public function minorHigh()
    {
        return view('minor-high');
    }

    /**
     * Display the minor low violations page.
     *
     * @return \Illuminate\View\View
     */
    public function minorLow()
    {
        return view('minor-low');
    }

    /**
     * Display the penalty information page.
     *
     * @return \Illuminate\View\View
     */
    public function penalty()
    {
        return view('penalty');
    }
}