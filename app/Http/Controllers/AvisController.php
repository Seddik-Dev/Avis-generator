<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Gemini\Laravel\Facades\Gemini;
use Throwable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
    public function index(Request $request)
    {
        return view('welcome', [
            'generatedAvis' => session('avis') ?? null,
        ]);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'societeAvis' => 'required|string|max:200',
            'nom' => 'required|string|max:100',
            'fonction' => 'required|string|max:120',
            'societe' => 'required|string|max:150',
            'metier' => 'nullable|string|max:100',
            'lang' => 'nullable|string|max:50',
        ]);

        $metier = $request->metier ?? 'professionnel';
        $lang = $request->lang ?? 'français';

        $prompt = "Considère toi comme un expert etre humain  en {$metier} et génère 50 avis client positif sur {$request->societeAvis} avec un ton professionnel. L'avis doit être court, pertinent, et rédigé en {$lang}. Il doit inclure une signature avec mon nom et ma fonction, et seulement l'avis. \n           {$request->nom}, {$request->fonction} | {$request->societe}";

        $apiKey = 'AIzaSyAX4nJa_p5PWj0B2ytKnRQG4-S9x7DNjGw';
        if (empty($apiKey)) {
            return redirect()->route('avis.index')->withErrors(['error' => 'Configuration API manquante'])->withInput();
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}";

        try {
            $response = Http::timeout(20)->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
            ]);

            if (!$response->successful()) {
                return redirect()->route('avis.index')->withErrors(['error' => 'Erreur API Gemini'])->withInput();
            }

            $data = $response->json();
            $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
            if ($text) {
                return redirect()->route('avis.index')->with('avis', $text)->withInput();
            }

            return redirect()->route('avis.index')->withErrors(['error' => 'Réponse vide de l\'API'])->withInput();
        } catch (Throwable $e) {
            return redirect()->route('avis.index')->withErrors(['error' => 'Erreur de connexion'])->withInput();
        }
    }
}
