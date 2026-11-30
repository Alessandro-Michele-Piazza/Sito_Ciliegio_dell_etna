<?php

namespace App\Http\Controllers;

use App\Models\Festivity;
use Illuminate\Http\Request;

class PublicController extends \App\Http\Controllers\Controller
{
    public function home()
    {
        Festivity::purgeExpiredThrottled();

        // Prima festività attiva con immagini: anteprima della sezione in home.
        // Senza festività la sezione è visibile solo agli admin.
        $festivityPreview = Festivity::visible()->first(fn(Festivity $festivity) => $festivity->hasImages());

        return view('welcome', [
            'festivityPreview' => $festivityPreview,
            'showFestivities' => $festivityPreview !== null || auth()->check(),
        ]);
    }

    public function contatti()
    {
        return view('contatti');
    }

    public function stanze()
    {
        return view('stanze');
    }

   
    public function ristorazione()
    {
        return view('ristorazione');
    }

    public function menu_domenicale()
    {
        return view('menu_domenicale');
    }

    public function esperienze()
    {
        return view('esperienze');
    }

    public function eventi()
    {
        return view('eventi');
    }

    public function winetour()
    {
        return view('wine_tour');
    }

    
    public function corso_pizzeria()
    {
        return view('corso_pizzeria');
    }

    public function corso_cucina()
    {
        return view('corso_cucina');
    }

    public function setLanguage($lang)
    {
        // Verifichiamo che la lingua sia tra quelle ammesse
        if (in_array($lang, ['it', 'en', 'es', 'fr', 'de'])) {
            session()->put('locale', $lang);
        }

        return redirect()->back();
    }

}
