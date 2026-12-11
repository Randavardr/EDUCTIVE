<?php

namespace App\Controllers;

use App\Libraries\EductiveContent;

/**
 * Serves the four static/client-interactive educational mini-games.
 */
class GamesController extends BaseController
{
    public function coloring(): string
    {
        return view('games/coloring', [
            'pageTitle'    => 'Mewarnai Gambar — EDUCTIVE',
            'activePage'   => 'coloring',
            'showBackRoom' => true,
            'templates'    => EductiveContent::coloringTemplates(),
        ]);
    }

    public function puzzle(): string
    {
        return view('games/puzzle', [
            'pageTitle'    => 'Puzzle Gambar — EDUCTIVE',
            'activePage'   => 'puzzle',
            'showBackRoom' => true,
            'templates'    => EductiveContent::puzzleTemplates(),
        ]);
    }

    public function quiz(): string
    {
        return view('games/quiz', [
            'pageTitle'    => 'Kuis Edukasi — EDUCTIVE',
            'activePage'   => 'quiz',
            'showBackRoom' => true,
            'quizBank'     => EductiveContent::quizQuestions(),
        ]);
    }

    public function waste(): string
    {
        return view('games/waste', [
            'pageTitle'    => 'Memilah Sampah — EDUCTIVE',
            'activePage'   => 'waste',
            'showBackRoom' => true,
            'wasteBins'    => EductiveContent::wasteBins(),
            'wasteItems'   => EductiveContent::wasteItems(),
        ]);
    }
}
